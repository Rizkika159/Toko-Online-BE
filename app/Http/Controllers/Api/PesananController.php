<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = DB::select("SELECT * FROM pesanan");
        return response()->json(["status" => "success", "data" => $pesanan], 200);
    }

    public function store(Request $request)
    {
        $id_pelanggan = $request->input('id_pelanggan');
        $total_harga = $request->input('total_harga');
        $tanggal = date('Y-m-d'); 

        DB::insert("INSERT INTO pesanan (id_pelanggan, tanggal_pesanan, total_harga) VALUES (?, ?, ?)", [$id_pelanggan, $tanggal, $total_harga]);
        
        $id_pesanan = DB::getPdo()->lastInsertId();

        $items = $request->input('items', []);
        foreach ($items as $item) {
            DB::insert("INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan) VALUES (?, ?, ?, ?)", [
                $id_pesanan, $item['id_produk'], $item['jumlah'], $item['harga_satuan']
            ]);
        }

        return response()->json(["status" => "success", "message" => "Pesanan & detail berhasil dibuat", "id_pesanan" => $id_pesanan], 201);
    }

    public function destroy($id)
    {
        DB::delete("DELETE FROM pesanan WHERE id_pesanan = ?", [$id]);
        return response()->json(["status" => "success", "message" => "Pesanan berhasil dihapus"], 200);
    }
}