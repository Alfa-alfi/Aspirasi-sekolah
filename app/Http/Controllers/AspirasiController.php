<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{   
    public function index()
{
    $title = 'Daftar Aspirasi';

    $query = Aspirasi::with('kategori')->orderByRaw("FIELD(status, 'diajukan', 'diproses', 'selesai')");
    if (Auth::check() && Auth::user()->role === 'admin') {
        // admin bisa lihat semua aspirasi
        $query->with('user');
    } else {
        // user hanya bisa melihat aspirasi miliknya
        $query->where('user_id', Auth::id());
    }

    $aspirasi = $query->get();

    return view('aspirasi.index', compact('title', 'aspirasi'));
}


    public function create()
    {
        $title = 'Form Aspirasi';
        $kategori = Kategori::all();

        return view('aspirasi.create', compact('title', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'kategori_id' => 'required',
            'tanggal' => 'required|date',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('aspirasi', 'public');
        }

        Aspirasi::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'kategori_id' => $request->kategori_id,
            'tanggal' => $request->tanggal,
            'photo' => $photoPath,
            'status' => 'diajukan',
        ]);

        return redirect()->route('aspirasi.index')
            ->with('success', 'Aspirasi berhasil dibuat!');
    }
    public function show($id)
{
    $aspirasi = Aspirasi::with('user','kategori')->findOrFail($id);
    $title = 'Detail Aspirasi';

    return view('aspirasi.show', compact('aspirasi','title'));
}

public function updateStatus(Request $request, $id)
{
    $aspirasi = Aspirasi::findOrFail($id);
    $aspirasi->status = $request->input('status');
    $aspirasi->save();

    return redirect()->route('aspirasi.index')->with('success', 'Status berhasil diperbarui!');
}


}
