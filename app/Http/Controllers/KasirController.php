<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    // ==========================================
    // 1. KASIR INTERNAL (Untuk Admin & Petugas)
    // ==========================================
    public function index()
    {
        $produks = DB::table('sembako')->where('stok', '>', 0)->get();
        return view('kasir.index', compact('produks'));
    }

    public function store(Request $request)
    {
        $cart = json_decode($request->cart, true);
        
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            foreach ($cart as $item) {
                $totalHarga += $item['harga_jual'] * $item['qty'];
            }

            // Simpan transaksi (dengan ID petugas yang login)
            $transaksiId = DB::table('transaksis')->insertGetId([
                'user_id' => Auth::id(), 
                'total_harga' => $totalHarga,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cart as $item) {
                DB::table('transaksi_details')->insert([
                    'transaksi_id' => $transaksiId,
                    'produk_id' => $item['id'],
                    'jumlah' => $item['qty'],
                    'subtotal' => $item['harga_jual'] * $item['qty'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('sembako')->where('id', $item['id'])->decrement('stok', $item['qty']);
            }

            DB::commit();
            return redirect()->route('kasir.index')->with('success', 'Transaksi berhasil! Total: Rp ' . number_format($totalHarga));

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    // ==========================================
    // 2. KATALOG PUBLIK (Untuk Pembeli Tanpa Login)
    // ==========================================
    public function katalog()
    {
        $produks = DB::table('sembako')->where('stok', '>', 0)->get();
        return view('kasir.katalog', compact('produks'));
    }

    public function checkoutPublik(Request $request)
    {
        $cart = json_decode($request->cart, true);
        
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            foreach ($cart as $item) {
                $totalHarga += $item['harga_jual'] * $item['qty'];
            }

            // Simpan transaksi (user_id = 0 karena pembeli publik)
            $transaksiId = DB::table('transaksis')->insertGetId([
                'user_id' => 0, 
                'total_harga' => $totalHarga,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cart as $item) {
                DB::table('transaksi_details')->insert([
                    'transaksi_id' => $transaksiId,
                    'produk_id' => $item['id'],
                    'jumlah' => $item['qty'],
                    'subtotal' => $item['harga_jual'] * $item['qty'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('sembako')->where('id', $item['id'])->decrement('stok', $item['qty']);
            }

            DB::commit();
            return redirect()->route('katalog')->with('success', 'Pesanan berhasil! Total: Rp ' . number_format($totalHarga));

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}