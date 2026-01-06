<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Register (daftar akun baru)
    public function register(Request $request)
    {
        // validasi input dari user
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users', // email gaboleh kembar
            'password' => 'required|string|min:8'
        ]);
        // simpan ke database
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']) // enkripsi password
        ]);
        // buat token untuk autentikasi
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Register berhasil, selamat bergabung!',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }
    // Login
    public function login(Request $request)
    {
        // validasi input dari user (cocok ga email & passwordnya dengan di database)
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Login gagal, email atau password salah!'
            ], 401);
        }
        // kalau berhasil, ambil data usernya
        $user = User::where('email', $request['email'])->firstOrFail();
        // buat token baru
        $token = $user->createToken('auth_token')->plainTextToken;
        // kasih response
        return response()->json([
            'message' => 'Login berhasil!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 200);
    }
    // Logout
    public function logout(Request $request)
    {
        // hapus semua token yang dimiliki user ini, jadi gabisa masuk lagi
        $request->user()->currentAccessToken()->delete();
        $response = [
            'message' => 'Logout berhasil, sampai jumpa lagi!'
        ];
        return response($response, 201);
    }
}
