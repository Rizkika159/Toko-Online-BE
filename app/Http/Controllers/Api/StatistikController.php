<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function index()
    {
        $q1 = DB::select("SELECT COUNT(*) as total_transaksi FROM pesanan");
        $q2 = DB::select("SELECT SUM(total_harga) as total_pendapatan FROM pesanan");

        return response()->json([
            "status" => "success",
            "data" => [
                "total_transaksi" => $q1[0]->total_transaksi ?? 0,
                "total_pendapatan" => $q2[0]->total_pendapatan ?? 0
            ]
        ], 200);
    }
}