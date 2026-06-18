<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $user = DB::select("SELECT * FROM users WHERE username = ? AND password = ?", [$username, $password]);

        if (!empty($user)) {

            $token = Str::random(32);
            $expiredAt = Carbon::now()->addMinutes(60)->format('Y-m-d H:i:s');

            DB::update("UPDATE users SET token = ?, token_expired_at = ? WHERE id = ?", [$token, $expiredAt, $user[0]->id]);

            return response()->json([
                "status" => "success",
                "token" => $token,
                "expired_at" => $expiredAt
            ], 200);
        } else {
            return response()->json([
                "status" => "error",
                "message" => "Autentikasi Gagal! Username atau password salah."
            ], 401);
        }
    }
}