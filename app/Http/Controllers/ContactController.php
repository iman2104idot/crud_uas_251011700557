<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    // Menampilkan halaman Contact Us
    public function index()
    {
        return view('contact.index');
    }

    // Menyimpan pesan dari pengunjung
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'kategori' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi kami!');
    }
}