<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TempatKuliner;

class OutletController extends Controller
{
    // Menampilkan halaman Outlet
    public function index()
    {
        // Mengambil seluruh data tempat kuliner dari database
        $tempatKuliners = TempatKuliner::all();

        // Mengirim data ke halaman Outlet
        return view('outlet.index', compact('tempatKuliners'));
    }
}