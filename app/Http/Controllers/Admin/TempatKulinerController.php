<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatKuliner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TempatKulinerController extends Controller
{
    // Menampilkan seluruh data tempat kuliner
    public function index()
    {
        $tempatKuliners = TempatKuliner::latest()->get();

        return view('admin.tempat-kuliner.index', compact('tempatKuliners'));
    }

    // Menampilkan formulir tambah data
    public function create()
    {
        return view('admin.tempat-kuliner.create');
    }

    // Menyimpan data tempat kuliner baru
    public function store(Request $request)
    {
        // Memvalidasi seluruh data termasuk koordinat
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_tempat' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_makanan' => 'required|string|max:255',
            'jam_operasional' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        // Menyimpan gambar ke penyimpanan publik
        $gambar = $request->file('gambar')->store('tempat-kuliner', 'public');

        // Menyimpan data tempat kuliner ke database
        TempatKuliner::create([
            'gambar' => $gambar,
            'nama_tempat' => $request->nama_tempat,
            'alamat' => $request->alamat,
            'jenis_makanan' => $request->jenis_makanan,
            'jam_operasional' => $request->jam_operasional,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('admin.tempat-kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil ditambahkan.');
    }

    // Menampilkan formulir edit berdasarkan ID
    public function edit(string $id)
    {
        $tempat = TempatKuliner::findOrFail($id);

        return view('admin.tempat-kuliner.edit', compact('tempat'));
    }

    // Memperbarui data tempat kuliner
    public function update(Request $request, string $id)
    {
        $tempat = TempatKuliner::findOrFail($id);

        // Memvalidasi data yang diperbarui
        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_tempat' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_makanan' => 'required|string|max:255',
            'jam_operasional' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        // Menyiapkan data yang akan diperbarui
        $data = $request->only([
            'nama_tempat',
            'alamat',
            'jenis_makanan',
            'jam_operasional',
            'latitude',
            'longitude',
        ]);

        // Memeriksa apakah admin mengunggah gambar baru
        if ($request->hasFile('gambar')) {

            // Menghapus gambar lama
            if ($tempat->gambar) {
                Storage::disk('public')->delete($tempat->gambar);
            }

            // Menyimpan gambar baru
            $data['gambar'] = $request->file('gambar')
                ->store('tempat-kuliner', 'public');
        }

        // Memperbarui data di database
        $tempat->update($data);

        return redirect()->route('admin.tempat-kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil diperbarui.');
    }

    // Menghapus data tempat kuliner
    public function destroy(string $id)
    {
        $tempat = TempatKuliner::findOrFail($id);

        // Menghapus gambar dari penyimpanan
        if ($tempat->gambar) {
            Storage::disk('public')->delete($tempat->gambar);
        }

        // Menghapus data dari database
        $tempat->delete();

        return redirect()->route('admin.tempat-kuliner.index')
            ->with('success', 'Data tempat kuliner berhasil dihapus.');
    }
}