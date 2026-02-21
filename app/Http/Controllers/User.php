<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class User extends Controller
{
    public function index()
    {
        return view('login');
    }
    public function login (Request $request)
    {
        try {
             // 1. validasi username dan password
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // 2. cek data username
        $data = DB::table('users')->where('username', $credentials['username'])->first();

        // 3. cek username
        if (!$data) {
            return back()->with('message', 'username tidak ditemukan');
        }

        // 4. cek password
        if (!Hash::check($credentials['password'], $data->password)) {
            return back()->with('message', 'Password salah');
        }

         // 5. cek role session
         // Apakah role ini sebagai admin 
        if($data->role == 'admin') {
            session([
                'id' => $data->id,
                'username' => $data->username,
                'role' => $data->role,
            ]);

            return redirect()->route('admin.dashboard')->with('message', 'Anda berhasil login sebagai admin');
        }

        // Apakah role ini sebagai petugas
        else if($data->role == 'petugas') {
            session([
                'id' => $data->id,
                'username' => $data->username,
                'role' => $data->role,
            ]);

            return redirect()->route('petugas.dashboard')->with('message', 'Anda berhasil login sebagai petugas');
        }

            // Apakah role ini sebagai peminjam
        else if($data->role == 'peminjam') {
            session([
                'id' => $data->id,
                'username' => $data->username,
                'role' => $data->role,
            ]);

            return redirect()->route('peminjam.dashboard')->with('message', 'Anda berhasil login sebagai peminjam');
        }
        } catch (\Exception $e) {
             return back()->with('message', 'Terjadi kesalahan saat login: ' . $e->getMessage());
        }
       
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['id', 'username', 'role']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('message', 'Anda berhasil logout');
    }
}

