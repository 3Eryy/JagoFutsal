<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    // REGISTER USER
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:tb_users,email',
            'phone'    => 'required',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'id'            => Str::uuid(),
            'name'          => $data['name'],
            'email'         => $data['email'],
            'phone'         => $data['phone'],
            'role'          => 'user',
            'password_hash' => Hash::make($data['password']),
        ]);

        event(new Registered($user));   // ← WAJIB

        Auth::login($user);

        return redirect('/email/verify');
    }


    // LOGIN USER
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password_hash)) {
            return back()->with('error', 'Email atau password salah');
        }

        Auth::login($user);

        if ($user->role == 'admin') {
            return redirect('admin/dashboard-admin');
        }

        return redirect('/dashboard');
    }

    // LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
