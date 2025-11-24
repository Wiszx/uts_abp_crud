<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BarangController extends Controller
{
    public function index()
    {
        try {
            // Ambil data barang dari API
            $response = Http::timeout(20)->get('http://jayarana.my.id/barang');
            $barangData = $response->json();

            $daftarBarang = $barangData['data'];
            $errorMsg = null;
        } catch (\Exception $e) {
            $daftarBarang = [];
            $errorMsg = $e->getMessage();
        }
        // dd($daftarBarang); // debug

        return view('barang.view_barang', [
            'barang' => $daftarBarang,
            'errorMsg' => $errorMsg
        ]);
    }

    public function store(Request $request)
    {
        $response = Http::post('http://jayarana.my.id/barang', [
            'nama_barang' => $request->nama_barang,
            'harga' => str_replace('.', '', $request->harga),
            'stok' => str_replace('.', '', $request->stok),
            'gambar' => $request->gambar
        ]);

        // handle success/error
        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Barang berhasil ditambah!');
        } else {
            return redirect('/barang')->with('error', 'Gagal menambah barang!');
        }
    }

    // public function show($id)
    // {
    //     $response = Http::get("http://jayarana.my.id/barang/$id");
    //     $detailBarang = $response->json();
    //     return view('barang.detail', ['barang' => $detailBarang]);
    // }


    public function update(Request $request, $id)
    {
        $response = Http::put("http://jayarana.my.id/barang/$id", [
            'nama_barang' => $request->nama_barang,
            'harga' => str_replace('.', '', $request->harga),
            'stok' => str_replace('.', '', $request->stok),
            'gambar' => $request->gambar
        ]);
        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Barang berhasil diupdate!');
        } else {
            return redirect('/barang')->with('error', 'Gagal update barang!');
        }
    }

    public function destroy($id)
    {
        $response = Http::delete("http://jayarana.my.id/barang/$id");
        if ($response->successful()) {
            return redirect('/barang')->with('success', 'Barang berhasil dihapus!');
        } else {
            return redirect('/barang')->with('error', 'Gagal hapus barang!');
        }
    }
}
