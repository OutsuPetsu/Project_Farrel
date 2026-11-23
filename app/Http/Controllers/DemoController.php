<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DemoController extends Controller
{
    public function admin()
    {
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
            'layanan' => [
                ['Cuci kering setrika', 'kg',  8000],
                ['Cuci kering',         'kg',  6000],
                ['Setrika saja',        'kg',  5000],
                ['Bedcover',            'pcs', 25000],
                ['Ekspres 6 jam',       'kg',  14000],
            ],
        ]);
    }

    public function layanan(): View
    {
        return view('admin.layanan', [
            'role' => 'admin',
            'layanan' => [
                ['nama' => 'Cuci kering setrika', 'kategori' => 'Reguler', 'satuan' => 'kg', 'tarif' => 8000, 'estimasi' => '3 hari'],
                ['nama' => 'Cuci kering', 'kategori' => 'Reguler', 'satuan' => 'kg', 'tarif' => 6000, 'estimasi' => '2 hari'],
                ['nama' => 'Setrika saja', 'kategori' => 'Reguler', 'satuan' => 'kg', 'tarif' => 5000, 'estimasi' => '1 hari'],
                ['nama' => 'Bedcover', 'kategori' => 'Barang khusus', 'satuan' => 'pcs', 'tarif' => 25000, 'estimasi' => '4 hari'],
                ['nama' => 'Ekspres 6 jam', 'kategori' => 'Ekspres', 'satuan' => 'kg', 'tarif' => 14000, 'estimasi' => '6 jam'],
            ],
        ]);
    }

    public function jadwalKurir(): View
    {
        return view('admin.jadwal-kurir', [
            'role' => 'admin',
            'jadwal' => [
                ['jam' => '09.00', 'jenis' => 'Penjemputan', 'pelanggan' => 'Siti Rahma', 'kurir' => 'Dimas', 'pesanan' => 'FC-161126-0027', 'status' => 'Selesai'],
                ['jam' => '10.30', 'jenis' => 'Pengantaran', 'pelanggan' => 'Budi Santoso', 'kurir' => 'Rudi', 'pesanan' => 'FC-141126-0019', 'status' => 'Selesai'],
                ['jam' => '13.00', 'jenis' => 'Pengantaran', 'pelanggan' => 'Ayu Lestari', 'kurir' => 'Fajar', 'pesanan' => 'FC-141126-0021', 'status' => 'Dalam perjalanan'],
                ['jam' => '14.30', 'jenis' => 'Penjemputan', 'pelanggan' => 'Rina Wulandari', 'kurir' => 'Dimas', 'pesanan' => 'Pesanan baru', 'status' => 'Menunggu'],
                ['jam' => '16.00', 'jenis' => 'Pengantaran', 'pelanggan' => 'Dedi Kurniawan', 'kurir' => 'Rudi', 'pesanan' => 'FC-141126-0024', 'status' => 'Menunggu cucian siap'],
            ],
        ]);
    }

    public function kasir(): View
    {
        return $this->transaksi('kasir');
    }

    public function transaksiAdmin(): View
    {
        return view('admin.transaksi', [
            'role' => 'admin',
            'transaksi' => [
                ['nota' => 'FC-161126-0027', 'tanggal' => '16 Nov 2026', 'pelanggan' => 'Siti Rahma', 'layanan' => 'Cuci kering setrika', 'total' => 61000, 'pembayaran' => 'Lunas', 'status' => 'Diproses'],
                ['nota' => 'FC-141126-0021', 'tanggal' => '14 Nov 2026', 'pelanggan' => 'Ayu Lestari', 'layanan' => 'Bedcover', 'total' => 48000, 'pembayaran' => 'Belum lunas', 'status' => 'Siap diantar'],
                ['nota' => 'FC-141126-0024', 'tanggal' => '14 Nov 2026', 'pelanggan' => 'Dedi Kurniawan', 'layanan' => 'Cuci kering', 'total' => 36000, 'pembayaran' => 'Lunas', 'status' => 'Dicuci'],
                ['nota' => 'FC-021126-0008', 'tanggal' => '2 Nov 2026', 'pelanggan' => 'Budi Santoso', 'layanan' => 'Setrika saja', 'total' => 48000, 'pembayaran' => 'Lunas', 'status' => 'Selesai'],
            ],
        ]);
    }

    public function profilLaundry(): View
    {
        return view('admin.profil-laundry', [
            'role' => 'admin',
            'profil' => [
                'nama' => 'FreshClean Laundry',
                'telepon' => '0812-3456-7890',
                'email' => 'halo@freshclean.test',
                'alamat' => 'Jl. Melati No. 12, Bandung',
                'jam_buka' => '08.00',
                'jam_tutup' => '20.00',
            ],
        ]);
    }

    private function transaksi(string $role): View
    {
        $items = [
            ['layanan' => 'Cuci kering setrika', 'jumlah' => 4.5, 'qty' => '4,5 kg', 'tarif' => 8000],
            ['layanan' => 'Setrika saja',        'jumlah' => 2,   'qty' => '2 kg',   'tarif' => 5000],
            ['layanan' => 'Bedcover',            'jumlah' => 1,   'qty' => '1 pcs',  'tarif' => 25000],
        ];

        return view('kasir.transaksi', [
            'role' => $role,
            'items' => $items,
            'total' => collect($items)->sum(fn ($i) => $i['jumlah'] * $i['tarif']),
            'noNota' => 'FC-161126-0027',
            'tanggal' => '16 Nov 2026',
            'pelanggan' => 'Siti Rahma',
            'layanan' => ['Cuci kering setrika', 'Cuci kering', 'Setrika saja', 'Bedcover', 'Ekspres 6 jam'],
            'kurir' => ['Dimas', 'Rudi', 'Fajar'],
        ]);
    }

    public function jadwalKasir(): View
    {
        return view('kasir.jadwal', [
            'role' => 'kasir',
            'jadwal' => [
                ['jam' => '09.00', 'jenis' => 'Penjemputan', 'pelanggan' => 'Siti Rahma', 'kurir' => 'Dimas', 'pesanan' => 'FC-161126-0027', 'status' => 'Selesai'],
                ['jam' => '10.30', 'jenis' => 'Pengantaran', 'pelanggan' => 'Budi Santoso', 'kurir' => 'Rudi', 'pesanan' => 'FC-141126-0019', 'status' => 'Selesai'],
                ['jam' => '13.00', 'jenis' => 'Pengantaran', 'pelanggan' => 'Ayu Lestari', 'kurir' => 'Fajar', 'pesanan' => 'FC-141126-0021', 'status' => 'Dalam perjalanan'],
                ['jam' => '14.30', 'jenis' => 'Penjemputan', 'pelanggan' => 'Rina Wulandari', 'kurir' => 'Dimas', 'pesanan' => 'Pesanan baru', 'status' => 'Menunggu'],
                ['jam' => '16.00', 'jenis' => 'Pengantaran', 'pelanggan' => 'Dedi Kurniawan', 'kurir' => 'Rudi', 'pesanan' => 'FC-141126-0024', 'status' => 'Menunggu cucian siap'],
            ],
        ]);
    }

    public function statusPesanan(): View
    {
        return view('kasir.status-pesanan', [
            'role' => 'kasir',
            'tahapan' => ['Diterima', 'Dicuci', 'Disetrika', 'Siap diantar', 'Selesai'],
            'pesanan' => [
                ['nomor' => 'FC-161126-0027', 'pelanggan' => 'Siti Rahma', 'tanggal' => '16 Nov 2026', 'tahap' => 2],
                ['nomor' => 'FC-141126-0021', 'pelanggan' => 'Ayu Lestari', 'tanggal' => '14 Nov 2026', 'tahap' => 3],
                ['nomor' => 'FC-141126-0024', 'pelanggan' => 'Dedi Kurniawan', 'tanggal' => '14 Nov 2026', 'tahap' => 1],
                ['nomor' => 'FC-021126-0008', 'pelanggan' => 'Budi Santoso', 'tanggal' => '2 Nov 2026', 'tahap' => 4],
            ],
        ]);
    }

    public function kurir()
    {
        return view('kurir.tugas', [
            'role' => 'kurir',
            'ringkas' => ['Penjemputan' => 3, 'Pengantaran' => 4, 'Selesai' => 2],
            'tugas' => [
                ['09.00', 'Jemput', 'Siti Rahma',     'FC-161126-0027', 'Selesai',              [],                                                         false],
                ['10.30', 'Antar',  'Budi Santoso',   'FC-141126-0019', 'Selesai',              [],                                                         false],
                ['13.00', 'Antar',  'Ayu Lestari',    'FC-141126-0021', 'Dalam perjalanan',     ['Dalam perjalanan', 'Tiba di lokasi', 'Terkirim'],         true],
                ['14.30', 'Jemput', 'Rina Wulandari', 'Pesanan baru',   'Menunggu',             ['Menunggu', 'Menuju lokasi', 'Sudah dijemput'],            false],
                ['16.00', 'Antar',  'Dedi Kurniawan', 'FC-141126-0024', 'Menunggu cucian siap', ['Menunggu cucian siap', 'Dalam perjalanan', 'Terkirim'],  false],
            ],
        ]);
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

    public function pelanggan()
    {
        return view('pelanggan.pesanan', [
            'inisial' => 'SR',
            'nama' => 'Siti Rahma',
            'langkah' => [
                ['Diterima',     '16 Nov, 09.12',   'done'],
                ['Dicuci',       '16 Nov, 13.40',   'done'],
                ['Disetrika',    'Sedang berjalan', 'now'],
                ['Siap diantar', 'Belum',           ''],
                ['Selesai',      'Belum',           ''],
            ],
            'riwayat' => [
                ['FC-161126-0027', '16 Nov 2026', 71000, 'Diproses'],
                ['FC-021126-0008', '2 Nov 2026',  48000, 'Selesai'],
                ['FC-191026-0031', '19 Okt 2026', 96000, 'Selesai'],
            ],
        ]);
    }
}
