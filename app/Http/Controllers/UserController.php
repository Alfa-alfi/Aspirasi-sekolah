<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
    $title = 'Tambah User';
    return view('user.create', compact('title'));
    }

    public function index()
{
    $title = "Daftar Akun Siswa"; // judul halaman
    $users = User::all(); // ambil semua user dari database ($users = User::where('role', 'user')->latest()->paginate(10);) <-admin tidak tampil
    return view('user.index', compact('users', 'title'));
}
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'name' => 'required',
            'nis' => 'nullable',
            'kelas' => 'nullable',
            'password' => 'required|min:6',
        ]);

        User::create([
            'username' => $request->username,
            'name' => $request->name,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'password' => bcrypt($request->password),
            'role' => 'user', 
        ]);
        
    return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
}  
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
    $user = User::findOrFail($id);

    $request->validate([
        'username' => 'required|unique:users,username,' . $user->id,
        'name' => 'required',
        'nis' => 'nullable',
        'kelas' => 'nullable',
        'password' => 'nullable|min:6',
    ]);

    $data = [
        'username' => $request->username,
        'name' => $request->name,
        'nis' => $request->nis,
        'kelas' => $request->kelas,
    ];

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return redirect()->route('user.index')->with('success', 'Akun siswa berhasil diperbarui!');
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return redirect()->route('user.index')->with('error', 'Tidak dapat menghapus akun admin!');
        }
        
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Akun siswa berhasil dihapus!');
    }
}