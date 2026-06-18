<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = DB::select("SELECT * FROM pelanggan");
        return response()->json(["status" => "success", "data" => $pelanggan], 200);
    }

    public function show($id)
    {
        $pelanggan = DB::select("SELECT * FROM pelanggan WHERE id_pelanggan = ?", [$id]);
        if (empty($pelanggan)) {
            return response()->json(["status" => "error", "message" => "Pelanggan tidak ditemukan"], 404);
        }
        return response()->json(["status" => "success", "data" => $pelanggan[0]], 200);
    }

    public function store(Request $request)
    {
        $nama = $request->input('nama');
        $email = $request->input('email');
        $no_hp = $request->input('no_hp');

        DB::insert("INSERT INTO pelanggan (nama, email, no_hp) VALUES (?, ?, ?)", [$nama, $email, $no_hp]);
        return response()->json(["status" => "success", "message" => "Pelanggan berhasil ditambahkan"], 201);
    }

    public function update(Request $request, $id)
    {
        $nama = $request->input('nama');
        $email = $request->input('email');
        $no_hp = $request->input('no_hp');

        DB::update("UPDATE pelanggan SET nama = ?, email = ?, no_hp = ? WHERE id_pelanggan = ?", [$nama, $email, $no_hp, $id]);
        return response()->json(["status" => "success", "message" => "Pelanggan berhasil diupdate"], 200);
    }

    public function destroy($id)
    {
        DB::delete("DELETE FROM pelanggan WHERE id_pelanggan = ?", [$id]);
        return response()->json(["status" => "success", "message" => "Pelanggan berhasil dihapus"], 200);
    }
}