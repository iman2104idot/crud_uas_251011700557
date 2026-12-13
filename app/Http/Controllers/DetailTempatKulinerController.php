<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;

class DetailTempatKulinerController extends Controller
{
    // Menampilkan detail tempat kuliner berdasarkan ID
    public function show($id)
    {
        // Mengambil data tempat kuliner berdasarkan ID
        $tempat = TempatKuliner::findOrFail($id);

        // Mengirim data ke halaman detail
        return view('detail', compact('tempat'));
    }
}