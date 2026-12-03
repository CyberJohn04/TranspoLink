<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function form(Request $r)
    {
        return view('auth', ['register' => $r->path() === 'register','page' => 'login']);
    }
    public function register(Request $r)
    {
        $r->merge(['email' => strtolower(trim((string)$r->email))]);
        $d = $r->validate(['name' => 'required|string|max:255','email' => 'required|email|max:255|unique:users','contact_number' => ['required','regex:/^09[0-9]{9}$/'],'password' => ['required','confirmed','max:72',Password::min(8)->letters()->numbers()]]);
        $u = new User($d);
        $u->role = 'passenger';
        $u->status = 'active';
        $u->save();
        Auth::login($u);
        $r->session()->regenerate();
        return redirect('/dashboard');
    }
    public function login(Request $r)
    {
        $r->merge(['email' => strtolower(trim((string)$r->email))]);
        $d = $r->validate(['email' => 'required|email','password' => 'required|string']);
        if (!Auth::attempt($d + ['status' => 'active'])) {
            return back()->withErrors(['email' => 'Invalid credentials or inactive account.'])->onlyInput('email');
        }$r->session()->regenerate();
        return redirect()->intended('/dashboard');
    }
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}
