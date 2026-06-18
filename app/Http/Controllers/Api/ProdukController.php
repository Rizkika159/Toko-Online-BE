<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    // 1. GET Semua Produk
    public function index()
    {
        $produk = DB::select("SELECT * FROM produk");
        return response()->json([
            "status" => "success",
            "data" => $produk
        ], 200);
    }

    // 2. GET Detail Produk Berdasarkan ID
    public function show($id)
    {
        $produk = DB::select("SELECT * FROM produk WHERE id_produk = ?", [$id]);

        if (empty($produk)) {
            return response()->json([
                "status" => "error",
                "message" => "Produk tidak ditemukan"
            ], 404);
        }

        return response()->json([
            "status" => "success",
            "data" => $produk[0]
        ], 200);
    }

    // 3. POST Tambah Produk Baru
    public function store(Request $request)
    {
        $nama_produk = $request->input('nama_produk');
        $harga = $request->input('harga');
        $stok = $request->input('stok');

        DB::insert("INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)", [
            $nama_produk, $harga, $stok
        ]);

        return response()->json([
            "status" => "success",
            "message" => "Produk berhasil ditambahkan"
        ], 201);
    }

    // 4. PUT Update/Edit Produk
    public function update(Request $request, $id)
    {
        $nama_produk = $request->input('nama_produk');
        $harga = $request->input('harga');
        $stok = $request->input('stok');

        $updated = DB::update("UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?", [
            $nama_produk, $harga, $stok, $id
        ]);

        if ($updated == 0) {
            return response()->json([
                "status" => "error",
                "message" => "Produk tidak ditemukan atau tidak ada perubahan data"
            ], 404);
        }

        return response()->json([
            "status" => "success",
            "message" => "Produk berhasil diupdate"
        ], 200);
    }

    // 5. DELETE Hapus Produk
    public function destroy($id)
    {
        $deleted = DB::delete("DELETE FROM produk WHERE id_produk = ?", [$id]);

        if ($deleted == 0) {
            return response()->json([
                "status" => "error",
                "message" => "Produk tidak ditemukan"
            ], 404);
        }

        return response()->json([
            "status" => "success",
            "message" => "Produk berhasil dihapus"
        ], 200);
    }
}