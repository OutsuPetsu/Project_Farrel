<?php

namespace App\Console\Commands;

use App\Models\CourierSchedule;
use App\Models\LaundryProfile;
use App\Models\LaundryService;
use App\Models\LaundryTransaction;
use App\Models\TransactionItem;
use App\Models\TransactionStatusHistory;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportLegacyLaundryData extends Command
{
    protected $signature = 'app:import-legacy-data';
    protected $description = 'Pindahkan data layanan/transaksi JSON lama ke tabel FreshClean tanpa menghapus berkas sumber.';

    public function handle(): int
    {
        $servicesPath = storage_path('app/layanan.json');
        $transactionsPath = storage_path('app/transaksi.json');
        $services = $this->readJson($servicesPath);
        $transactions = $this->readJson($transactionsPath);
        $serviceMap = [];

        foreach ($services as $row) {
            $service = LaundryService::firstOrCreate(['name' => $row['nama']], [
                'category' => $row['kategori'] ?? 'Reguler', 'unit' => $row['satuan'] ?? 'kg',
                'rate' => (int) ($row['tarif'] ?? 0), 'estimate' => $row['estimasi'] ?? '3 hari', 'active' => true,
            ]);
            $serviceMap[$service->name] = $service;
        }

        foreach ($transactions as $row) {
            if (empty($row['nota']) || LaundryTransaction::where('note_number', $row['nota'])->exists()) continue;
            DB::transaction(function () use ($row, &$serviceMap): void {
                $sourceDate = $row['tanggal'] ?? now()->format('d M Y');
                try { $createdAt = Carbon::parse($sourceDate); } catch (\Throwable) { $createdAt = now(); }
                $transaction = LaundryTransaction::create([
                    'note_number' => $row['nota'], 'customer_name' => $row['pelanggan'] ?? 'Pelanggan lama',
                    'customer_phone' => ($row['hp'] ?? '') !== '-' ? ($row['hp'] ?? null) : null,
                    'total' => (int) ($row['total'] ?? 0),
                    'payment_status' => ($row['pembayaran'] ?? '') === 'Lunas' ? 'paid' : 'unpaid',
                    'payment_method' => 'legacy', 'status' => $row['status'] ?? 'Diterima',
                    'estimate' => $row['estimasi'] ?? null, 'created_at' => $createdAt,
                ]);
                foreach (($row['items'] ?? []) as $item) {
                    $name = $item['layanan'] ?? 'Layanan lama';
                    $service = $serviceMap[$name] ?? LaundryService::firstOrCreate(['name' => $name], [
                        'category' => 'Reguler', 'unit' => 'kg', 'rate' => (int) ($item['tarif'] ?? 0), 'estimate' => '3 hari', 'active' => false,
                    ]);
                    $serviceMap[$name] = $service;
                    TransactionItem::create([
                        'transaction_id' => $transaction->id, 'service_id' => $service->id,
                        'service_name' => $name, 'unit' => $service->unit,
                        'quantity' => (float) ($item['jumlah'] ?? 1), 'rate' => (int) ($item['tarif'] ?? $service->rate),
                        'subtotal' => (int) ($item['subtotal'] ?? 0),
                    ]);
                }
                TransactionStatusHistory::create([
                    'transaction_id' => $transaction->id, 'status' => $transaction->status,
                    'note' => 'Status awal diimpor dari data JSON lama.', 'created_at' => $createdAt,
                ]);
                if (!empty($row['jadwal'])) {
                    $courier = User::where('role', 'kurir')->where('name', $row['jadwal']['kurir'] ?? '')->first();
                    CourierSchedule::create([
                        'transaction_id' => $transaction->id, 'courier_id' => $courier?->id,
                        'courier_name' => $row['jadwal']['kurir'] ?? null,
                        'kind' => $row['jadwal']['jenis'] ?? 'Penjemputan',
                        'scheduled_date' => $row['jadwal']['tanggal'] ?? now()->toDateString(),
                        'scheduled_time' => $row['jadwal']['jam'] ?? '09:00',
                        'address' => $row['jadwal']['alamat'] ?? '-', 'status' => $row['jadwal']['status'] ?? 'Menunggu',
                    ]);
                }
            });
        }

        $profilePath = storage_path('app/profil.json');
        $profile = $this->readJson($profilePath);
        if ($profile && !LaundryProfile::exists()) {
            LaundryProfile::create([
                'name' => $profile['nama'] ?? 'FreshClean Laundry', 'phone' => $profile['telepon'] ?? null,
                'email' => $profile['email'] ?? null, 'address' => $profile['alamat'] ?? null,
                'opens_at' => $profile['jam_buka'] ?? null, 'closes_at' => $profile['jam_tutup'] ?? null,
            ]);
        }

        $this->info(count($services) . ' layanan diproses; ' . count($transactions) . ' transaksi lama diperiksa. Berkas JSON tetap dipertahankan.');

        return self::SUCCESS;
    }

    private function readJson(string $path): array
    {
        if (!is_file($path)) return [];
        $data = json_decode(file_get_contents($path), true);
        return is_array($data) ? $data : [];
    }
}
