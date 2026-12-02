<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//load Model User
use App\Models\User;

//load HASH untuk cek password
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //tampilkan laman login (jika sudah login langsung ke dashboard)
    public function login(Request $request)
    {
        if ($request->session()->get('logged_in')) {
            return redirect('/dashboard');
        }
        return view('login');
    }

    //fungsi untuk login
    public function cek(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        //mencari data email di table users
        $data = User::where('email', $request->email)->first();

        //jika datanya ketemu
        if ($data) {
            //cek apakah password sama
            if (Hash::check($request->password, $data->password)) {
                //buat ulang id session (cegah session fixation)
                $request->session()->regenerate();
                //simpan session
                session(['email' => $request->email]);
                session(['logged_in' => true]);
                //masuk ke dashboard
                return redirect('/dashboard');
            }
        }

        //email atau password salah, kembali ke login
        return redirect('/')
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah');
    }

    //fungsi untuk logout
    public function logout(Request $request)
    {
        //hapus semua session
        $request->session()->flush();
        //buat token baru
        $request->session()->regenerateToken();
        //kembali ke login
        return redirect('/')->with('sukses', 'Anda telah logout');
    }
}
