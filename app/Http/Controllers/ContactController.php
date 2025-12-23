<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('kontak');
    }

    public function send(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'email' => 'required|email',
            'pesan' => 'required|string|min:10',
        ]);

        // 👉 versi simple (tanpa simpan DB / email dulu)
        // nanti bisa dikembangkan kirim email / simpan database

        return back()->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
