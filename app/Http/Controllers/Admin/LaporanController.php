<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatKuliner;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Membuat dan mengunduh laporan tempat kuliner dalam PDF
    public function cetak()
    {
        // Mengambil seluruh data tempat kuliner
        $tempatKuliners = TempatKuliner::all();

        // Membuat PDF berdasarkan tampilan laporan
        $pdf = Pdf::loadView(
            'admin.laporan.pdf',
            compact('tempatKuliners')
        );

        // Mengatur ukuran kertas menjadi A4 dengan orientasi landscape
        $pdf->setPaper('A4', 'landscape');

        // Mengunduh file PDF
        return $pdf->download('laporan-tempat-kuliner.pdf');
    }
}