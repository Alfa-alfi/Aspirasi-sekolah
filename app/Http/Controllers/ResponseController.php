<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responses;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function store(Request $request, Aspirasi $aspirasi) {
        // validasi input, memastikan pesan tidak kosong
        $request->validate(['message' => 'required']);

        /* cek apakah penggunna adalah 'user' dan mencoba membalas aspirasi milik orang lain */
        if (Auth::user()->role == 'user'
        && $aspirasi->user_id !== Auth::id()) {
            // menghentikan eksekusi dan menampilkan error 403 (Forbidden)
            abort(403);
        }

        // menyimpan balasan ke dalam database
        Responses::create([
            // menghubungkan balasan dengan aspirasi yang bersangkutan
            'aspirasi_id' => $aspirasi->id,
            // menghubungkan balasan dengan pengguna yang mengirim
            'user_id' => Auth::id(),
            // menyimpan isi pesan dari pengguna
            'message' => $request->message,
        ]);

        // redirect kembali ke halaman detail aspirasi dengan pesan sukses
        return redirect()->route('aspirasi.show', $aspirasi)->with('success', 'Balasan dikirim.');
    }
}
