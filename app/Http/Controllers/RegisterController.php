<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index() {
        return view('auth.register');
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|alpha_dash|min:3|max:255|unique:users',
            'password' => 'required|min:5|max:255'
        ]);

        // Secara default, kita beri role 'siswa'
        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['username'] = strtolower($validatedData['username']);
        $validatedData['role'] = 'siswa';

        User::create($validatedData);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}