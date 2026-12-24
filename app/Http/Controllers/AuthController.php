<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Sai email hoặc mật khẩu.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        return redirect()->intended('/');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        Auth::login(\App\Models\User::create($data)); // is_admin mặc định là false
        $r->session()->regenerate();
        return redirect('/');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
}
