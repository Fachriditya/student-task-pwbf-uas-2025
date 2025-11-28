<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles') 
                     ->orderBy('nama', 'asc')
                     ->get();
        
        return view('admin.user.index', [
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:user,email', 
            'password' => 'required|string',
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
        ]);

        try {
            User::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('admin.user.index')
                             ->with('success', 'User baru berhasil ditambahkan (Tanpa Role).');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Gagal menyimpan user: ' . $e->getMessage())
                             ->withInput();
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'password' => 'nullable|string',
        ]);

        try {
            $user = User::findOrFail($id);

            $data = [
                'nama' => $request->nama,
            ];

            if (!empty($request->password)) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return redirect()->route('admin.user.index')
                             ->with('success', 'Data user berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Gagal update user: ' . $e->getMessage())
                             ->withInput();
        }
    }

    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return redirect()->route('admin.user.index')
                             ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        try {
            $user = User::findOrFail($id);
            
            $user->roles()->detach();
            
            $user->delete();

            return redirect()->route('admin.user.index')
                             ->with('success', 'User berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->route('admin.user.index')
                             ->with('error', 'Gagal menghapus user. Mungkin data ini terikat dengan data lain.');
        }
    }
}