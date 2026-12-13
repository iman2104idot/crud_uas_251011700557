<?php

namespace App\Http\Controllers;

use App\Models\TempatKuliner;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Menampilkan halaman utama website
    public function index(Request $request)
    {
        // Mengambil kata kunci pencarian
        $keyword = $request->keyword;

        // Membuat query data tempat kuliner
        $query = TempatKuliner::query();

        // Melakukan pencarian berdasarkan nama tempat
        if ($keyword) {
            $query->where('nama_tempat', 'like', '%' . $keyword . '%');
        }

        // Mengambil data dengan pagination 6 data per halaman
        $tempatKuliners = $query->latest()
            ->paginate(6)
            ->withQueryString();

        // Mengirim data ke halaman beranda
        return view('home', compact('tempatKuliners', 'keyword'));
    }
}