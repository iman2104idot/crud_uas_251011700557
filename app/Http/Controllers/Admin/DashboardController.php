<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatKuliner;

class DashboardController extends Controller
{
    // Menampilkan halaman dashboard admin
    public function index()
    {
        // Menghitung jumlah seluruh tempat kuliner
        $jumlahTempat = TempatKuliner::count();

        // Mengirim jumlah data ke halaman dashboard
        return view('admin.dashboard', compact('jumlahTempat'));
    }
}