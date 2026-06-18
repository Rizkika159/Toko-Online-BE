<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

use Carbon\Carbon;

class CekTokenCustom
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-Auth-Token');

        if (!$token) {
            return response()->json([
                "status" => "error",
                "message" => "Akses Ditolak! Token tidak ditemukan."
            ], 403);
        }

$waktuSekarang = \Carbon\Carbon::now()->format('Y-m-d H:i:s');

$user = DB::select("SELECT * FROM users WHERE token = ? AND token_expired_at > ?", [$token, $waktuSekarang]);

        if (empty($user)) {
            return response()->json([
                "status" => "error",
                "message" => "Akses Ditolak! Token tidak valid atau sudah expired. Silakan login kembali."
            ], 403);
        }

        return $next($request);
    }
}