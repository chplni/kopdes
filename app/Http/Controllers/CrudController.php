<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CrudController extends Controller
{
    private function getFields($unit, $t)
    {
        return config("kopdes.units.{$unit}.tables.{$t}.fields") ?? [];
    }

    public function index($unit, $t)
    {
        if (!Schema::hasTable($t)) return "Tabel {$t} belum dibuat.";

        $data = DB::table($t)->get();
        $fields = $this->getFields($unit, $t);

        return view('crud.index', compact('data', 'unit', 't', 'fields'));
    }

    public function create($unit, $t)
    {
        $fields = $this->getFields($unit, $t);
        return view('crud.form', compact('unit', 't', 'fields'));
    }

    public function store(Request $request, $unit, $t)
    {
        $fields = $this->getFields($unit, $t);
        $insertData = [];

        foreach ($fields as $fieldName => $type) {
            if ($type === 'img') {
                if ($request->hasFile($fieldName)) {
                    $insertData[$fieldName] = $request->file($fieldName)->store('produk', 'public');
                }
            } else {
                $insertData[$fieldName] = $request->input($fieldName);
            }
        }

        // Logika otomatis untuk Simpan Pinjam
        if ($t === 'simpanpinjam') {
            $insertData['sisa_pinjaman'] = $request->input('jumlah_pinjaman');
            $insertData['status'] = 'Belum Lunas';
        }

        $insertData['created_at'] = now();
        $insertData['updated_at'] = now();

        DB::table($t)->insert($insertData);

        return redirect()->route('crud.index', ['unit' => $unit, 't' => $t])->with('success', 'Data berhasil ditambahkan!');
    }

    public function destroy($unit, $t, $id)
    {
        DB::table($t)->where('id', $id)->delete();
        return redirect()->route('crud.index', ['unit' => $unit, 't' => $t])->with('success', 'Data berhasil dihapus.');
    }

    // FITUR BAYAR ANGSURAN
    public function bayarAngsuran(Request $request, $unit, $t, $id)
    {
        $pinjaman = DB::table($t)->where('id', $id)->first();
        $sisaBaru = $pinjaman->sisa_pinjaman - $request->input('nominal_bayar');
        $statusBaru = ($sisaBaru <= 0) ? 'Lunas' : 'Belum Lunas';
        if ($sisaBaru < 0) $sisaBaru = 0;

        DB::table($t)->where('id', $id)->update([
            'sisa_pinjaman' => $sisaBaru,
            'status' => $statusBaru,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Pembayaran berhasil! Sisa: Rp ' . number_format($sisaBaru));
    }

        public function edit($unit, $t, $id)
    {
        $fields = $this->getFields($unit, $t);
        $data = DB::table($t)->where('id', $id)->first();
        
        return view('crud.edit', compact('data', 'unit', 't', 'fields'));
    }

    public function update(Request $request, $unit, $t, $id)
    {
        $fields = $this->getFields($unit, $t);
        $updateData = [];

        foreach ($fields as $fieldName => $type) {
            if ($type === 'img') {
                if ($request->hasFile($fieldName)) {
                    // Hapus gambar lama jika ada
                    $oldData = DB::table($t)->where('id', $id)->first();
                    if ($oldData->$fieldName) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($oldData->$fieldName);
                    }
                    // Simpan gambar baru
                    $updateData[$fieldName] = $request->file($fieldName)->store('produk', 'public');
                }
            } else {
                $updateData[$fieldName] = $request->input($fieldName);
            }
        }

        // Logika khusus simpan pinjam (jika nominal pinjaman diubah)
        if ($t === 'simpanpinjam' && $request->has('jumlah_pinjaman')) {
            $updateData['sisa_pinjaman'] = $request->input('jumlah_pinjaman');
        }

        $updateData['updated_at'] = now();

        DB::table($t)->where('id', $id)->update($updateData);

        return redirect()->route('crud.index', ['unit' => $unit, 't' => $t])->with('success', 'Data berhasil diperbarui!');
    }
}