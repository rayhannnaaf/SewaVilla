<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        // cookie "ingat saya" mengisi email otomatis
        return view('auth.login', ['emailCookie' => $request->cookie('singgah_email')]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'pw' => ['required'],
        ]);

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['pw']])) {
            return back()
                ->withErrors(['pw' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate(); // cegah session fixation

        if ($request->boolean('ingat')) {
            Cookie::queue('singgah_email', $data['email'], 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget('singgah_email'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'pw' => ['required', 'min:8'],
            'pw2' => ['required', 'same:pw'],
            'setuju' => ['accepted'],
        ]);

        User::create([
            'name' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['pw']),
        ]);

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil. Silakan masuk.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Kamu sudah keluar.');
    }
}