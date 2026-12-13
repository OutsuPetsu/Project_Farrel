<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function admin()
    {
        $layanan = $this->daftarLayanan();

        return view('admin.dashboard', [
            'role' => 'admin',
            'kpi' => [
                ['Omzet bulan ini',      'Rp 18.450.000', 'Naik dari bulan lalu',  '#17613A'],
                ['Transaksi hari ini',   '26',            '8 menunggu pembayaran', null],
                ['Cucian diproses',      '41',            '5 melewati estimasi',   '#8A5A00'],
                ['Pengantaran hari ini', '12',            '3 kurir bertugas',      null],
            ],
            'omzet' => [
                ['Sen', 1.2], ['Sel', 1.8], ['Rab', 1.5], ['Kam', 2.4],
                ['Jum', 2.1], ['Sab', 3.0], ['Min', 2.6],
            ],
            'status' => [
                ['Diterima',           14, 34, '#5A7078'],
                ['Dicuci / disetrika', 27, 66, '#C98A12'],
                ['Siap diantar',        9, 22, '#2F6FD6'],
                ['Selesai',            38, 92, '#1F8A52'],
            ],
            'layanan' => array_map(fn (array $item) => [$item['nama'], $item['satuan'], $item['tarif']], $layanan),
        ]);
    }

    public function layanan(): View
    {
        return view('admin.layanan', [
            'role' => 'admin',
            'layanan' => $this->daftarLayanan(),
        ]);
    }

    public function editLayanan(int $index): View|RedirectResponse
    {
        $layanan = $this->daftarLayanan();
        abort_unless(array_key_exists($index, $layanan), 404);

        return view('admin.edit-layanan', ['role' => 'admin', 'index' => $index, 'item' => $layanan[$index]]);
    }

    public function updateLayanan(Request $request, int $index): RedirectResponse
    {
        $layanan = $this->daftarLayanan();
        abort_unless(array_key_exists($index, $layanan), 404);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:60'],
            'satuan' => ['required', 'string', 'max:20'],
            'tarif' => ['required', 'integer', 'min:1'],
            'estimasi' => ['required', 'string', 'max:40'],
        ]);

        $layanan[$index] = $data;
        $this->simpanLayanan($layanan);

        return redirect()->route('admin.layanan')->with('status', 'Data layanan berhasil diperbarui.');
    }

    public function hapusLayanan(int $index): RedirectResponse
    {
        $layanan = $this->daftarLayanan();
        abort_unless(array_key_exists($index, $layanan), 404);

        array_splice($layanan, $index, 1);
        $this->simpanLayanan($layanan);

        return redirect()->route('admin.layanan')->with('status', 'Data layanan berhasil dihapus.');
    }

    /** @return array<int, array{nama: string, kategori: string, satuan: string, tarif: int, estimasi: string}> */
    private function daftarLayanan(): array
    {
        $path = storage_path('app/layanan.json');
        if (! is_file($path)) {
            $this->simpanLayanan([
                ['nama' => 'Cuci kering setrika', 'kategori' => 'Reguler', 'satuan' => 'kg', 'tarif' => 8000, 'estimasi' => '3 hari'],
                ['nama' => 'Cuci kering', 'kategori' => 'Reguler', 'satuan' => 'kg', 'tarif' => 6000, 'estimasi' => '2 hari'],
                ['nama' => 'Setrika saja', 'kategori' => 'Reguler', 'satuan' => 'kg', 'tarif' => 5000, 'estimasi' => '1 hari'],
                ['nama' => 'Bedcover', 'kategori' => 'Barang khusus', 'satuan' => 'pcs', 'tarif' => 25000, 'estimasi' => '4 hari'],
                ['nama' => 'Ekspres 6 jam', 'kategori' => 'Ekspres', 'satuan' => 'kg', 'tarif' => 14000, 'estimasi' => '6 jam'],
            ]);
        }

        $data = json_decode(file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }

    /** @param array<int, array<string, mixed>> $layanan */
    private function simpanLayanan(array $layanan): void
    {
        file_put_contents(storage_path('app/layanan.json'), json_encode($layanan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    public function jadwalKurir(): View
    {
        return view('admin.jadwal-kurir', [
            'role' => 'admin',
            'jadwal' => $this->jadwalTransaksi(),
        ]);
    }

    public function kasir(): View
    {
        return $this->transaksi('kasir');
    }

    public function simpanTransaksi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan' => ['required', 'string', 'max:100'],
            'hp' => ['nullable', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.layanan' => ['required', 'string', 'max:100'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'jadwal_jenis' => ['required', 'in:Penjemputan,Pengantaran'],
            'jadwal_tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jadwal_jam' => ['required', 'date_format:H:i'],
            'kurir' => ['required', 'in:Dimas,Rudi,Fajar'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        $transaksi = $this->buatTransaksi($validated, $validated['jadwal_jenis'], $validated['kurir']);

        return redirect()->route('kasir.status-pesanan')->with('status', 'Transaksi ' . $transaksi['nota'] . ' berhasil dibuat.');
    }

    public function buatPesananPelanggan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggan' => ['required', 'string', 'max:100'],
            'hp' => ['required', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.layanan' => ['required', 'string', 'max:100'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'jadwal_tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jadwal_jam' => ['required', 'date_format:H:i'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        $transaksi = $this->buatTransaksi($validated, 'Penjemputan', 'Dimas');
        session()->put('pelanggan', ['nama' => $validated['pelanggan'], 'hp' => $validated['hp']]);

        return redirect()->route('pelanggan.pesanan')->with('status', 'Pesanan ' . $transaksi['nota'] . ' berhasil dibuat.');
    }

    /** @param array<string, mixed> $validated
     *  @return array<string, mixed>
     */
    private function buatTransaksi(array $validated, string $jenisJadwal, string $kurir): array
    {
        $daftarLayanan = collect($this->daftarLayanan())->keyBy('nama');
        $items = collect($validated['items'])->map(function (array $item) use ($daftarLayanan): array {
            $layanan = $daftarLayanan->get($item['layanan']);
            if (! $layanan) {
                abort(422, 'Layanan yang dipilih sudah tidak tersedia.');
            }

            $jumlah = (float) $item['jumlah'];

            return [
                'layanan' => $layanan['nama'],
                'jumlah' => $jumlah,
                'qty' => rtrim(rtrim(number_format($jumlah, 2, ',', '.'), '0'), ',') . ' ' . $layanan['satuan'],
                'tarif' => (int) $layanan['tarif'],
                'subtotal' => (int) round($jumlah * $layanan['tarif']),
            ];
        })->all();

        $transaksi = [
            'nota' => $this->nomorNota(),
            'tanggal' => now()->format('d M Y'),
            'pelanggan' => $validated['pelanggan'],
            'hp' => $validated['hp'] ?? '',
            'items' => $items,
            'layanan' => implode(', ', array_column($items, 'layanan')),
            'total' => array_sum(array_column($items, 'subtotal')),
            'pembayaran' => 'Belum lunas',
            'status' => 'Diterima',
            'estimasi' => collect($items)->pluck('layanan')->map(fn (string $nama) => $daftarLayanan[$nama]['estimasi'])->unique()->implode(', '),
            'jadwal' => [
                'jenis' => $jenisJadwal,
                'tanggal' => $validated['jadwal_tanggal'],
                'jam' => $validated['jadwal_jam'],
                'kurir' => $kurir,
                'alamat' => $validated['alamat'],
                'status' => 'Menunggu',
            ],
        ];

        $transaksiTersimpan = $this->daftarTransaksi();
        $transaksiTersimpan[] = $transaksi;
        $this->simpanTransaksiKeFile($transaksiTersimpan);

        return $transaksi;
    }

    public function transaksiAdmin(): View
    {
        $contoh = [
            ['nota' => 'FC-161126-0027', 'tanggal' => '16 Nov 2026', 'pelanggan' => 'Siti Rahma', 'layanan' => 'Cuci kering setrika', 'total' => 61000, 'pembayaran' => 'Lunas', 'status' => 'Diproses'],
            ['nota' => 'FC-141126-0021', 'tanggal' => '14 Nov 2026', 'pelanggan' => 'Ayu Lestari', 'layanan' => 'Bedcover', 'total' => 48000, 'pembayaran' => 'Belum lunas', 'status' => 'Siap diantar'],
            ['nota' => 'FC-141126-0024', 'tanggal' => '14 Nov 2026', 'pelanggan' => 'Dedi Kurniawan', 'layanan' => 'Cuci kering', 'total' => 36000, 'pembayaran' => 'Lunas', 'status' => 'Dicuci'],
            ['nota' => 'FC-021126-0008', 'tanggal' => '2 Nov 2026', 'pelanggan' => 'Budi Santoso', 'layanan' => 'Setrika saja', 'total' => 48000, 'pembayaran' => 'Lunas', 'status' => 'Selesai'],
        ];

        return view('admin.transaksi', [
            'role' => 'admin',
            'transaksi' => array_merge(array_reverse($this->daftarTransaksi()), $contoh),
        ]);
    }

    public function profilLaundry(): View
    {
        return view('admin.profil-laundry', ['role' => 'admin', 'profil' => $this->profil()]);
    }

    public function simpanProfilLaundry(Request $request): RedirectResponse
    {
        $profil = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
        ]);

        $this->simpanProfil([
            'nama' => $profil['nama_usaha'], 'telepon' => $profil['telepon'],
            'email' => $profil['email'], 'alamat' => $profil['alamat'],
            'jam_buka' => $profil['jam_buka'], 'jam_tutup' => $profil['jam_tutup'],
        ]);

        return redirect()->route('admin.profil-laundry')->with('status', 'Profil laundry berhasil disimpan.');
    }

    private function profil(): array
    {
        $default = [
            'nama' => 'FreshClean Laundry', 'telepon' => '0812-3456-7890',
            'email' => 'halo@freshclean.test', 'alamat' => 'Jl. Melati No. 12, Bandung',
            'jam_buka' => '08:00', 'jam_tutup' => '20:00',
        ];
        $path = storage_path('app/profil.json');
        $data = is_file($path) ? json_decode(file_get_contents($path), true) : null;

        return is_array($data) ? array_merge($default, $data) : $default;
    }

    private function simpanProfil(array $profil): void
    {
        file_put_contents(storage_path('app/profil.json'), json_encode($profil, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    private function transaksi(string $role): View
    {
        $tersimpan = session('transaksi_tersimpan');
        $items = $tersimpan['items'] ?? [];
        $layanan = $this->daftarLayanan();

        return view('kasir.transaksi', [
            'role' => $role,
            'items' => $items,
            'total' => $tersimpan['total'] ?? 0,
            'transaksiTersimpan' => $tersimpan,
            'noNota' => $tersimpan['nota'] ?? null,
            'tanggal' => $tersimpan['tanggal'] ?? now()->format('d M Y'),
            'pelanggan' => $tersimpan['pelanggan'] ?? old('pelanggan', ''),
            'layanan' => $layanan,
            'kurir' => ['Dimas', 'Rudi', 'Fajar'],
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    private function daftarTransaksi(): array
    {
        $data = json_decode((string) @file_get_contents(storage_path('app/transaksi.json')), true);

        return is_array($data) ? $data : [];
    }

    /** @param array<int, array<string, mixed>> $transaksi */
    private function simpanTransaksiKeFile(array $transaksi): void
    {
        file_put_contents(storage_path('app/transaksi.json'), json_encode($transaksi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    private function nomorNota(): string
    {
        $tanggal = now()->format('ymd');
        $jumlahHariIni = collect($this->daftarTransaksi())->filter(fn (array $item) => str_starts_with($item['nota'], 'FC-' . $tanggal . '-'))->count();

        return sprintf('FC-%s-%04d', $tanggal, $jumlahHariIni + 1);
    }

    public function jadwalKasir(): View
    {
        return view('kasir.jadwal', [
            'role' => 'kasir',
            'jadwal' => $this->jadwalTransaksi(),
        ]);
    }

    /** @return array<int, array{jam: string, jenis: string, pelanggan: string, kurir: string, pesanan: string, status: string, tanggal: string, alamat: string}> */
    private function jadwalTransaksi(): array
    {
        return collect($this->daftarTransaksi())
            ->filter(fn (array $transaksi) => isset($transaksi['jadwal']))
            ->map(fn (array $transaksi) => [
                'jam' => str_replace(':', '.', $transaksi['jadwal']['jam']),
                'jenis' => $transaksi['jadwal']['jenis'],
                'pelanggan' => $transaksi['pelanggan'],
                'kurir' => $transaksi['jadwal']['kurir'],
                'pesanan' => $transaksi['nota'],
                'status' => $transaksi['jadwal']['jenis'] === 'Pengantaran'
                    && ! in_array($transaksi['status'], ['Siap diantar', 'Selesai'], true)
                        ? 'Menunggu cucian siap'
                        : $transaksi['jadwal']['status'],
                'tanggal' => $transaksi['jadwal']['tanggal'],
                'alamat' => $transaksi['jadwal']['alamat'],
            ])
            ->sortBy(fn (array $jadwal) => $jadwal['tanggal'] . ' ' . $jadwal['jam'])
            ->values()
            ->all();
    }

    public function statusPesanan(): View
    {
        $transaksiBaru = collect($this->daftarTransaksi())->map(function (array $transaksi): array {
            $tahap = array_search($transaksi['status'] ?? '', ['Diterima', 'Dicuci', 'Disetrika', 'Siap diantar', 'Selesai'], true);
            $tahap = $tahap === false ? 0 : $tahap;
            $menungguJemput = $tahap === 0
                && ($transaksi['jadwal']['jenis'] ?? null) === 'Penjemputan'
                && ($transaksi['jadwal']['status'] ?? null) !== 'Sudah dijemput';

            return [
                'nomor' => $transaksi['nota'],
                'pelanggan' => $transaksi['pelanggan'],
                'tanggal' => $transaksi['tanggal'],
                'layanan' => $transaksi['layanan'],
                'total' => $transaksi['total'],
                'statusKurir' => $transaksi['jadwal']['status'] ?? null,
                'tahap' => $tahap,
                'bolehLanjut' => $tahap < 3 && ! $menungguJemput,
                'menungguJemput' => $menungguJemput,
            ];
        })->all();

        return view('kasir.status-pesanan', [
            'role' => 'kasir',
            'tahapan' => ['Diterima', 'Dicuci', 'Disetrika', 'Siap diantar', 'Selesai'],
            'pesanan' => array_reverse($transaksiBaru),
        ]);
    }

    public function hapusTransaksi(string $nota): RedirectResponse
    {
        $transaksi = $this->daftarTransaksi();
        $jumlahAwal = count($transaksi);
        $transaksi = array_values(array_filter($transaksi, fn (array $item) => $item['nota'] !== $nota));

        abort_if(count($transaksi) === $jumlahAwal, 404);

        $this->simpanTransaksiKeFile($transaksi);

        return redirect()->route('kasir.status-pesanan')->with('status', 'Pesanan ' . $nota . ' berhasil dihapus.');
    }

    public function lanjutkanStatusPesanan(string $nota): RedirectResponse
    {
        $transaksi = $this->daftarTransaksi();
        $index = array_search($nota, array_column($transaksi, 'nota'), true);
        abort_if($index === false, 404);

        $statusBerikutnya = [
            'Diterima' => 'Dicuci',
            'Dicuci' => 'Disetrika',
            'Disetrika' => 'Siap diantar',
        ];
        $statusSaatIni = $transaksi[$index]['status'];
        abort_unless(isset($statusBerikutnya[$statusSaatIni]), 409);
        abort_unless(
            $statusSaatIni !== 'Diterima'
                || ($transaksi[$index]['jadwal']['jenis'] ?? null) !== 'Penjemputan'
                || ($transaksi[$index]['jadwal']['status'] ?? null) === 'Sudah dijemput',
            409,
        );

        $statusBaru = $statusBerikutnya[$statusSaatIni];
        $transaksi[$index]['status'] = $statusBaru;

        if ($statusBaru === 'Siap diantar') {
            $transaksi[$index]['jadwal']['jenis'] = 'Pengantaran';
            $transaksi[$index]['jadwal']['status'] = 'Menunggu';
            if ($transaksi[$index]['jadwal']['tanggal'] < now()->toDateString()) {
                $transaksi[$index]['jadwal']['tanggal'] = now()->toDateString();
            }
        }

        $this->simpanTransaksiKeFile($transaksi);

        return redirect()->route('kasir.status-pesanan')->with('status', 'Status pesanan ' . $nota . ' diperbarui menjadi ' . $statusBaru . '.');
    }

    public function kurir()
    {
        $jadwal = $this->jadwalTransaksi();

        return view('kurir.tugas', [
            'role' => 'kurir',
            'ringkas' => [
                'Penjemputan' => collect($jadwal)->where('jenis', 'Penjemputan')->count(),
                'Pengantaran' => collect($jadwal)->where('jenis', 'Pengantaran')->count(),
                'Total jadwal' => count($jadwal),
            ],
            'tugas' => array_map(fn (array $tugas) => [
                $tugas['jam'], $tugas['jenis'], $tugas['pelanggan'], $tugas['pesanan'], $tugas['status'], [], false,
                $tugas['alamat'], $tugas['tanggal'],
            ], $jadwal),
        ]);
    }

    public function konfirmasiKurir(string $nota): RedirectResponse
    {
        $transaksi = $this->daftarTransaksi();
        $index = array_search($nota, array_column($transaksi, 'nota'), true);
        abort_if($index === false || ! isset($transaksi[$index]['jadwal']), 404);
        abort_unless($transaksi[$index]['jadwal']['status'] === 'Menunggu', 409);

        $jenisTugas = $transaksi[$index]['jadwal']['jenis'];
        abort_unless($jenisTugas !== 'Pengantaran' || $transaksi[$index]['status'] === 'Siap diantar', 409);
        $statusBaru = $jenisTugas === 'Penjemputan' ? 'Sudah dijemput' : 'Sudah diantar';
        $transaksi[$index]['jadwal']['status'] = $statusBaru;
        if ($jenisTugas === 'Pengantaran') {
            $transaksi[$index]['status'] = 'Selesai';
        }

        $this->simpanTransaksiKeFile($transaksi);

        return redirect()->route('kurir.tugas')->with('status', 'Pesanan ' . $nota . ' dikonfirmasi: ' . $statusBaru . '.');
    }

    public function riwayatKurir(): View
    {
        return view('kurir.riwayat', [
            'role' => 'kurir',
            'riwayat' => [
                ['tanggal' => '16 Nov 2026', 'jam' => '09.00', 'jenis' => 'Penjemputan', 'pelanggan' => 'Siti Rahma', 'pesanan' => 'FC-161126-0027'],
                ['tanggal' => '15 Nov 2026', 'jam' => '16.30', 'jenis' => 'Pengantaran', 'pelanggan' => 'Budi Santoso', 'pesanan' => 'FC-151126-0019'],
                ['tanggal' => '14 Nov 2026', 'jam' => '13.00', 'jenis' => 'Pengantaran', 'pelanggan' => 'Ayu Lestari', 'pesanan' => 'FC-141126-0021'],
                ['tanggal' => '13 Nov 2026', 'jam' => '10.00', 'jenis' => 'Penjemputan', 'pelanggan' => 'Rina Wulandari', 'pesanan' => 'FC-131126-0014'],
            ],
        ]);
    }

    public function pelanggan(): View
    {
        $akun = session('pelanggan', ['nama' => 'Siti Rahma', 'hp' => '']);
        $tahapan = ['Diterima', 'Dicuci', 'Disetrika', 'Siap diantar', 'Selesai'];
        $pesanan = collect($this->daftarTransaksi())
            ->filter(fn (array $transaksi) => $akun['hp'] !== '' && ($transaksi['hp'] ?? '') === $akun['hp'])
            ->map(function (array $transaksi) use ($tahapan): array {
                $tahap = array_search($transaksi['status'] ?? '', $tahapan, true);

                return [
                    ...$transaksi,
                    'tahap' => $tahap === false ? 0 : $tahap,
                ];
            })
            ->reverse()
            ->values();

        return view('pelanggan.pesanan', [
            'inisial' => strtoupper(substr($akun['nama'], 0, 1)),
            'nama' => $akun['nama'],
            'hp' => $akun['hp'],
            'profil' => $this->profil(),
            'layanan' => $this->daftarLayanan(),
            'pesanan' => $pesanan,
            'tahapan' => $tahapan,
        ]);
    }
}
