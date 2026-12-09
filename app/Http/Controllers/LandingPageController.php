<?php

namespace App\Http\Controllers;

class LandingPageController extends Controller
{
    public function index()
    {
        $units = [
            ['emoji' => '🛒', 'nama' => 'Gerai Sembako',  'desc' => 'Beras, minyak, gula & kebutuhan harian warga.'],
            ['emoji' => '💰', 'nama' => 'Simpan Pinjam',  'desc' => 'Simpanan dan pinjaman anggota yang aman.'],
            ['emoji' => '🏥', 'nama' => 'Klinik Desa',    'desc' => 'Layanan kesehatan dekat dari rumah.'],
            ['emoji' => '💊', 'nama' => 'Apotek Desa',    'desc' => 'Obat lengkap dengan harga terjangkau.'],
            ['emoji' => '📦', 'nama' => 'Pergudangan',    'desc' => 'Gudang & cold storage hasil panen.'],
            ['emoji' => '🚚', 'nama' => 'Logistik',       'desc' => 'Distribusi barang cepat sampai tujuan.'],
            ['emoji' => '🏢', 'nama' => 'Administrasi',   'desc' => 'Data anggota, RAT, SHU & laporan.'],
        ];

        return view('landing', compact('units'));
    }
}