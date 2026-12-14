<?php

namespace App\Http\Controllers;

use App\Models\CourierSchedule;
use App\Models\LaundryProfile;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\Models\TransactionItem;
use App\Models\TransactionStatusHistory;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FreshCleanController extends Controller
{
    private const STATUSES = ['Diterima', 'Dicuci', 'Disetrika', 'Siap diantar', 'Selesai'];

    public function admin(): View
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth();
        $transactions = LaundryTransaction::query();
        $kpi = [
            ['Omzet bulan ini', 'Rp ' . number_format((clone $transactions)->where('payment_status', 'paid')->where('created_at', '>=', $monthStart)->sum('total'), 0, ',', '.'), 'Pembayaran lunas', '#17613A'],
            ['Transaksi hari ini', (string) (clone $transactions)->whereDate('created_at', $today)->count(), 'Pesanan tercatat', null],
            ['Cucian diproses', (string) (clone $transactions)->whereIn('status', ['Diterima', 'Dicuci', 'Disetrika'])->count(), 'Belum siap diantar', '#8A5A00'],
            ['Jadwal hari ini', (string) CourierSchedule::whereDate('scheduled_date', $today)->whereIn('status', ['Menunggu', 'Dalam perjalanan'])->count(), 'Penjemputan/pengantaran', null],
        ];
        $countAll = max(1, (clone $transactions)->count());
        $status = collect(self::STATUSES)->map(function (string $name) use ($transactions, $countAll): array {
            $count = (clone $transactions)->where('status', $name)->count();
            return [$name, $count, (int) round($count / $countAll * 100), '#347b72'];
        })->all();
        $layanan = LaundryService::where('active', true)->orderBy('name')->get()->map(fn (LaundryService $s) => [$s->name, $s->unit, $s->rate, $s->id])->all();

        return view('admin.dashboard', compact('kpi', 'status', 'layanan') + ['role' => 'admin']);
    }

    public function layanan(): View
    {
        $layanan = LaundryService::where('active', true)->orderBy('name')->get()->map->toFormArray()->all();
        return view('admin.layanan', ['role' => 'admin', 'layanan' => $layanan]);
    }

    public function editLayanan(LaundryService $service): View
    {
        abort_unless($service->active, 404);
        return view('admin.edit-layanan', ['role' => 'admin', 'index' => $service->id, 'item' => $service->toFormArray()]);
    }

    public function updateLayanan(Request $request, LaundryService $service): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('laundry_services', 'name')->ignore($service->id)],
            'kategori' => ['required', 'string', 'max:60'], 'satuan' => ['required', 'string', 'max:20'],
            'tarif' => ['required', 'integer', 'min:1'], 'estimasi' => ['required', 'string', 'max:40'],
        ]);
        $service->update(['name' => $data['nama'], 'category' => $data['kategori'], 'unit' => $data['satuan'],
            'rate' => $data['tarif'], 'estimate' => $data['estimasi']]);
        return redirect()->route('admin.layanan')->with('status', 'Data layanan berhasil diperbarui.');
    }

    public function hapusLayanan(LaundryService $service): RedirectResponse
    {
        $service->update(['active' => false]);
        return redirect()->route('admin.layanan')->with('status', 'Layanan dinonaktifkan dan tidak akan muncul pada pesanan baru.');
    }

    public function jadwalKurir(): View
    {
        return view('admin.jadwal-kurir', ['role' => 'admin', 'jadwal' => $this->scheduleRows()]);
    }

    public function kasir(): View
    {
        return $this->transactionForm();
    }

    public function simpanTransaksi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pelanggan' => ['required', 'string', 'max:100'], 'hp' => ['nullable', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'], 'items.*.service_id' => ['required', 'integer', 'exists:laundry_services,id'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'jadwal_jenis' => ['required', Rule::in(['Penjemputan', 'Pengantaran'])],
            'jadwal_tanggal' => ['required', 'date', 'after_or_equal:today'], 'jadwal_jam' => ['required', 'date_format:H:i'],
            'kurir' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'kurir')],
            'alamat' => ['required', 'string', 'max:255'],
        ]);
        $transaction = $this->createTransaction($data, auth()->user(), false);
        return redirect()->route('kasir.status-pesanan')->with('status', 'Transaksi ' . $transaction->note_number . ' berhasil dibuat.');
    }

    public function buatPesananPelanggan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'], 'items.*.service_id' => ['required', 'integer', 'exists:laundry_services,id'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'jadwal_tanggal' => ['required', 'date', 'after_or_equal:today'], 'jadwal_jam' => ['required', 'date_format:H:i'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);
        $transaction = $this->createTransaction($data, auth()->user(), true);
        return redirect()->route('pelanggan.pesanan')->with('status', 'Pesanan ' . $transaction->note_number . ' berhasil dibuat.');
    }

    private function createTransaction(array $data, User $actor, bool $customerOrder): LaundryTransaction
    {
        return DB::transaction(function () use ($data, $actor, $customerOrder): LaundryTransaction {
            $services = LaundryService::where('active', true)->whereIn('id', collect($data['items'])->pluck('service_id'))->get()->keyBy('id');
            abort_if($services->count() !== collect($data['items'])->pluck('service_id')->unique()->count(), 422, 'Salah satu layanan sudah tidak aktif.');
            $items = collect($data['items'])->map(function (array $row) use ($services): array {
                $service = $services->get((int) $row['service_id']);
                $quantity = (float) $row['jumlah'];
                return ['service' => $service, 'quantity' => $quantity, 'subtotal' => (int) round($quantity * $service->rate)];
            });
            $note = 'FC-' . now()->format('ymd') . '-' . str_pad((string) (LaundryTransaction::whereDate('created_at', today())->count() + 1), 4, '0', STR_PAD_LEFT);
            $estimate = $items->pluck('service.estimate')->unique()->implode(', ');
            $customer = $customerOrder ? $actor : null;
            $transaction = LaundryTransaction::create([
                'note_number' => $note, 'customer_id' => $customer?->id, 'cashier_id' => $customerOrder ? null : $actor->id,
                'customer_name' => $customer?->name ?? $data['pelanggan'], 'customer_phone' => $customer?->phone ?? ($data['hp'] ?? null),
                'total' => $items->sum('subtotal'), 'payment_status' => 'unpaid', 'status' => 'Diterima', 'estimate' => $estimate,
            ]);
            foreach ($items as $item) {
                $service = $item['service'];
                TransactionItem::create(['transaction_id' => $transaction->id, 'service_id' => $service->id,
                    'service_name' => $service->name, 'unit' => $service->unit, 'quantity' => $item['quantity'],
                    'rate' => $service->rate, 'subtotal' => $item['subtotal']]);
            }
            $courier = isset($data['kurir']) ? User::find($data['kurir']) : null;
            CourierSchedule::create(['transaction_id' => $transaction->id, 'courier_id' => $courier?->id,
                'courier_name' => $courier?->name, 'kind' => $customerOrder ? 'Penjemputan' : $data['jadwal_jenis'],
                'scheduled_date' => $data['jadwal_tanggal'], 'scheduled_time' => $data['jadwal_jam'],
                'address' => $data['alamat'], 'status' => 'Menunggu']);
            TransactionStatusHistory::create(['transaction_id' => $transaction->id, 'user_id' => $actor->id,
                'status' => 'Diterima', 'note' => 'Pesanan dibuat.']);

            if ($customer) $customer->notify(new OrderStatusChanged($transaction, 'Pesanan diterima. Kami akan memperbarui status saat proses dimulai.'));
            if ($courier) $courier->notify(new OrderStatusChanged($transaction, 'Tugas ' . ($customerOrder ? 'penjemputan' : strtolower($data['jadwal_jenis'])) . ' baru telah diberikan kepada Anda.'));
            if ($customerOrder) User::whereIn('role', ['admin', 'kasir'])->each(fn (User $staff) => $staff->notify(new OrderStatusChanged($transaction, 'Pesanan baru dari ' . $transaction->customer_name . '.')));

            return $transaction;
        });
    }

    public function transaksiAdmin(): View
    {
        $transaksi = LaundryTransaction::with('items')->latest()->get()->map(fn (LaundryTransaction $t) => $this->transactionArray($t))->all();
        return view('admin.transaksi', ['role' => 'admin', 'transaksi' => $transaksi]);
    }

    public function profilLaundry(): View
    {
        return view('admin.profil-laundry', ['role' => 'admin', 'profil' => $this->profile()->toFormArray()]);
    }

    public function simpanProfilLaundry(Request $request): RedirectResponse
    {
        $data = $request->validate(['nama_usaha' => ['required', 'string', 'max:100'], 'telepon' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:100'], 'alamat' => ['required', 'string', 'max:255'],
            'jam_buka' => ['required', 'date_format:H:i'], 'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka']]);
        $profile = $this->profile();
        $profile->update(['name' => $data['nama_usaha'], 'phone' => $data['telepon'], 'email' => $data['email'],
            'address' => $data['alamat'], 'opens_at' => $data['jam_buka'], 'closes_at' => $data['jam_tutup']]);
        return redirect()->route('admin.profil-laundry')->with('status', 'Profil laundry berhasil disimpan.');
    }

    public function jadwalKasir(): View
    {
        return view('kasir.jadwal', ['role' => 'kasir', 'jadwal' => $this->scheduleRows()]);
    }

    public function statusPesanan(): View
    {
        $pesanan = LaundryTransaction::with('items', 'schedule')->latest()->get()->map(function (LaundryTransaction $t): array {
            $data = $this->transactionArray($t);
            $stage = array_search($t->status, self::STATUSES, true);
            $stage = $stage === false ? 0 : $stage;
            $waitingPickup = $stage === 0 && ($data['jadwal']['jenis'] ?? null) === 'Penjemputan' && ($data['jadwal']['status'] ?? null) !== 'Sudah dijemput';
            return ['nomor' => $t->note_number, 'pelanggan' => $t->customer_name, 'tanggal' => $t->created_at->format('d M Y'),
                'layanan' => collect($data['items'])->pluck('layanan')->implode(', '), 'total' => $t->total,
                'pembayaran' => $this->paymentLabel($t->payment_status), 'statusKurir' => $data['jadwal']['status'] ?? '—',
                'tahap' => $stage, 'bolehLanjut' => $stage < 3 && !$waitingPickup, 'menungguJemput' => $waitingPickup,
                'history' => $t->statusHistory()->with('user')->get()->map(fn ($h) => ['status' => $h->status, 'note' => $h->note, 'date' => $h->created_at->format('d/m/Y H:i'), 'user' => $h->user?->name ?? 'Sistem'])->all()];
        })->all();
        return view('kasir.status-pesanan', ['role' => 'kasir', 'tahapan' => self::STATUSES, 'pesanan' => $pesanan]);
    }

    public function hapusTransaksi(string $nota): RedirectResponse
    {
        $transaction = LaundryTransaction::where('note_number', $nota)->firstOrFail();
        $transaction->delete();
        return redirect()->route('kasir.status-pesanan')->with('status', 'Pesanan ' . $nota . ' berhasil dihapus.');
    }

    public function lanjutkanStatusPesanan(string $nota): RedirectResponse
    {
        $transaction = LaundryTransaction::with('schedule')->where('note_number', $nota)->firstOrFail();
        $next = ['Diterima' => 'Dicuci', 'Dicuci' => 'Disetrika', 'Disetrika' => 'Siap diantar'];
        abort_unless(isset($next[$transaction->status]), 409);
        $schedule = $transaction->schedule->first();
        abort_unless($transaction->status !== 'Diterima' || !$schedule || $schedule->kind !== 'Penjemputan' || $schedule->status === 'Sudah dijemput', 409);
        $newStatus = $next[$transaction->status];
        DB::transaction(function () use ($transaction, $schedule, $newStatus): void {
            $transaction->update(['status' => $newStatus]);
            if ($newStatus === 'Siap diantar' && $schedule) {
                $schedule->update(['kind' => 'Pengantaran', 'status' => 'Menunggu', 'scheduled_date' => max($schedule->scheduled_date->toDateString(), today()->toDateString())]);
            }
            TransactionStatusHistory::create(['transaction_id' => $transaction->id, 'user_id' => auth()->id(), 'status' => $newStatus,
                'note' => 'Status diperbarui oleh staf.']);
        });
        $transaction->refresh();
        $transaction->customer?->notify(new OrderStatusChanged($transaction, 'Status pesanan diperbarui menjadi ' . $newStatus . '.'));
        return redirect()->route('kasir.status-pesanan')->with('status', 'Status pesanan ' . $nota . ' diperbarui menjadi ' . $newStatus . '.');
    }

    public function tandaiLunas(string $nota): RedirectResponse
    {
        $transaction = LaundryTransaction::where('note_number', $nota)->firstOrFail();
        abort_if($transaction->payment_status === 'paid', 409, 'Pesanan ini sudah lunas.');
        $transaction->update(['payment_status' => 'paid', 'payment_method' => 'cash']);
        TransactionStatusHistory::create(['transaction_id' => $transaction->id, 'user_id' => auth()->id(), 'status' => $transaction->status,
            'note' => 'Pembayaran tunai dicatat lunas.']);
        $transaction->customer?->notify(new OrderStatusChanged($transaction, 'Pembayaran tunai untuk pesanan ini telah dicatat lunas.'));
        return back()->with('status', 'Pembayaran ' . $nota . ' dicatat lunas secara tunai.');
    }

    public function kurir(): View
    {
        $all = $this->scheduleRows(auth()->id());
        $tasks = array_map(fn (array $task) => [$task['jam'], $task['jenis'], $task['pelanggan'], $task['pesanan'], $task['status'], [], false, $task['alamat'], $task['tanggal']], $all);
        return view('kurir.tugas', ['role' => 'kurir', 'ringkas' => [
            'Penjemputan' => collect($all)->where('jenis', 'Penjemputan')->count(), 'Pengantaran' => collect($all)->where('jenis', 'Pengantaran')->count(), 'Total jadwal' => count($all)], 'tugas' => $tasks]);
    }

    public function konfirmasiKurir(string $nota): RedirectResponse
    {
        $transaction = LaundryTransaction::with('schedule')->where('note_number', $nota)->firstOrFail();
        $schedule = $transaction->schedule->first();
        abort_unless($schedule && $schedule->courier_id === auth()->id() && $schedule->status === 'Menunggu', 403);
        abort_unless($schedule->kind !== 'Pengantaran' || $transaction->status === 'Siap diantar', 409);
        $status = $schedule->kind === 'Penjemputan' ? 'Sudah dijemput' : 'Sudah diantar';
        DB::transaction(function () use ($transaction, $schedule, $status): void {
            $schedule->update(['status' => $status]);
            if ($status === 'Sudah diantar') {
                $transaction->update(['status' => 'Selesai']);
                TransactionStatusHistory::create(['transaction_id' => $transaction->id, 'user_id' => auth()->id(), 'status' => 'Selesai', 'note' => 'Pengantaran dikonfirmasi kurir.']);
            } else {
                TransactionStatusHistory::create(['transaction_id' => $transaction->id, 'user_id' => auth()->id(), 'status' => $transaction->status, 'note' => 'Kurir mengonfirmasi penjemputan.']);
            }
        });
        $transaction->refresh();
        $transaction->customer?->notify(new OrderStatusChanged($transaction, 'Kurir mengonfirmasi: ' . $status . '.'));
        return redirect()->route('kurir.tugas')->with('status', 'Pesanan ' . $nota . ' dikonfirmasi: ' . $status . '.');
    }

    public function riwayatKurir(): View
    {
        $riwayat = CourierSchedule::with('transaction')->where('courier_id', auth()->id())->whereIn('status', ['Sudah dijemput', 'Sudah diantar'])
            ->latest('scheduled_date')->get()->map(fn (CourierSchedule $s) => ['tanggal' => $s->scheduled_date->format('d M Y'), 'jam' => substr($s->scheduled_time, 0, 5),
                'jenis' => $s->kind, 'pelanggan' => $s->transaction->customer_name, 'pesanan' => $s->transaction->note_number])->all();
        return view('kurir.riwayat', ['role' => 'kurir', 'riwayat' => $riwayat]);
    }

    public function pelanggan(): View
    {
        $user = auth()->user();
        $orders = $user->customerTransactions()->with('items', 'schedule')->latest()->get();
        $pesanan = $orders->map(function (LaundryTransaction $t): array {
            $data = $this->transactionArray($t);
            $stage = array_search($t->status, self::STATUSES, true);
            return $data + ['tahap' => $stage === false ? 0 : $stage,
                'history' => $t->statusHistory()->latest()->get()->map(fn ($h) => ['status' => $h->status, 'note' => $h->note, 'date' => $h->created_at->format('d/m/Y H:i')])->all()];
        })->all();
        return view('pelanggan.pesanan', ['inisial' => strtoupper(substr($user->name, 0, 1)), 'nama' => $user->name, 'hp' => $user->phone,
            'profil' => $this->profile()->toFormArray(), 'layanan' => LaundryService::where('active', true)->orderBy('name')->get()->map->toFormArray()->all(),
            'pesanan' => $pesanan, 'tahapan' => self::STATUSES]);
    }

    private function transactionForm(): View
    {
        $saved = session('transaksi_tersimpan');
        return view('kasir.transaksi', ['role' => 'kasir', 'items' => $saved['items'] ?? [], 'total' => $saved['total'] ?? 0,
            'transaksiTersimpan' => $saved, 'noNota' => $saved['nota'] ?? null, 'tanggal' => $saved['tanggal'] ?? now()->format('d M Y'),
            'pelanggan' => old('pelanggan', ''), 'layanan' => LaundryService::where('active', true)->orderBy('name')->get()->map->toFormArray()->all(),
            'kurir' => User::where('role', 'kurir')->orderBy('name')->get()]);
    }

    private function transactionArray(LaundryTransaction $transaction): array
    {
        $items = $transaction->items->map(fn (TransactionItem $item) => ['layanan' => $item->service_name, 'jumlah' => (float) $item->quantity,
            'qty' => rtrim(rtrim(number_format((float) $item->quantity, 2, ',', '.'), '0'), ',') . ' ' . $item->unit,
            'tarif' => $item->rate, 'subtotal' => $item->subtotal])->all();
        $schedule = $transaction->schedule->first();
        return ['id' => $transaction->id, 'nota' => $transaction->note_number, 'tanggal' => $transaction->created_at?->format('d M Y') ?? '',
            'pelanggan' => $transaction->customer_name, 'hp' => $transaction->customer_phone, 'items' => $items,
            'layanan' => collect($items)->pluck('layanan')->implode(', '), 'total' => $transaction->total,
            'pembayaran' => $this->paymentLabel($transaction->payment_status), 'payment_status' => $transaction->payment_status,
            'status' => $transaction->status, 'estimasi' => $transaction->estimate,
            'jadwal' => $schedule ? ['jenis' => $schedule->kind, 'tanggal' => $schedule->scheduled_date->toDateString(),
                'jam' => substr($schedule->scheduled_time, 0, 5), 'kurir' => $schedule->courier?->name ?? $schedule->courier_name ?? 'Belum ditugaskan',
                'alamat' => $schedule->address, 'status' => $schedule->status] : null];
    }

    private function scheduleRows(?int $courierId = null): array
    {
        return CourierSchedule::with('transaction', 'courier')->when($courierId, fn ($q) => $q->where('courier_id', $courierId))
            ->orderBy('scheduled_date')->orderBy('scheduled_time')->get()->map(function (CourierSchedule $s): array {
                $status = $s->kind === 'Pengantaran' && !in_array($s->transaction->status, ['Siap diantar', 'Selesai'], true) ? 'Menunggu cucian siap' : $s->status;
                return ['jam' => substr($s->scheduled_time, 0, 5), 'jenis' => $s->kind, 'pelanggan' => $s->transaction->customer_name,
                    'kurir' => $s->courier?->name ?? $s->courier_name ?? 'Belum ditugaskan', 'pesanan' => $s->transaction->note_number,
                    'status' => $status, 'tanggal' => $s->scheduled_date->toDateString(), 'alamat' => $s->address];
            })->all();
    }

    private function profile(): LaundryProfile
    {
        return LaundryProfile::firstOrCreate([], ['name' => 'FreshClean Laundry', 'phone' => '0812-3456-7890', 'email' => 'halo@freshclean.test',
            'address' => 'Jl. Melati No. 12, Bandung', 'opens_at' => '08:00', 'closes_at' => '20:00']);
    }

    private function paymentLabel(string $status): string
    {
        return $status === 'paid' ? 'Lunas' : ($status === 'pending' ? 'Menunggu pembayaran' : 'Belum lunas');
    }
}
