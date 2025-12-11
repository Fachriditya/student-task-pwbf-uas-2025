<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Role;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::with('roles')
            ->where('email', $request->input('email'))
            ->first();

        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'Email tidak ditemukan.'])
                ->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'Password salah.'])
                ->withInput();
        }
        
        $roleUtama = $user->roles->first();

        if (!$roleUtama) {
             return redirect()->back()
                ->withErrors(['email' => 'Akun ini belum memiliki Role / Hak Akses.'])
                ->withInput();
        }

        Auth::login($user);

        $request->session()->put([
            'user_id' => $user->iduser,
            'user_name' => $user->nama,
            'user_email' => $user->email,
            'user_role' => $roleUtama->idrole,
            'user_role_name' => $roleUtama->nama_role,
            'user_status' => 'active'
        ]);

        $roleId = $roleUtama->idrole;

        switch ($roleId) {
            case 1:
                return redirect()->route('admin.dashboard.index')->with('success', 'Login berhasil!');
            case 2:
                return redirect()->route('dokter.dashboard.index')->with('success', 'Login berhasil!');
            case 3:
                return redirect()->route('perawat.dashboard.index')->with('success', 'Login berhasil!');
            case 4:
                return redirect()->route('resepsionis.dashboard.index')->with('success', 'Login berhasil!');
            case 5:
                return redirect()->route('pemilik.dashboard.index')->with('success', 'Login berhasil!');
            default:
                return redirect('/')->with('success', 'Login berhasil sebagai ' . $roleUtama->nama_role);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Logout berhasil!');
    }
}