{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

{{-- Judul halaman --}}
@section('title', 'Tambah Tempat Kuliner')

@section('page-heading', 'Tambah Tempat Kuliner')

@section('content')

{{-- CSS Leaflet lokal --}}
<link rel="stylesheet" href="{{ asset('assets/leaflet/leaflet.css') }}">

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="admin-page-heading mb-4">
        <h2>Tambah Tempat Kuliner</h2>
        <p class="text-muted">Masukkan informasi tempat kuliner baru.</p>
    </div>

    {{-- Kartu form tambah data --}}
    <div class="card admin-form-card shadow-sm">
        <div class="card-header">
            <h5>Formulir Tempat Kuliner</h5>
            <small>Lengkapi seluruh informasi berikut.</small>
        </div>

        <div class="card-body p-4">

            {{-- Form tambah data --}}
            <form action="{{ route('admin.tempat-kuliner.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Input gambar --}}
                <div class="mb-4">
                    <label for="gambar" class="form-label">Gambar Tempat Kuliner</label>
                    <input type="file" name="gambar" id="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*" required>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input nama tempat --}}
                <div class="mb-4">
                    <label for="nama_tempat" class="form-label">Nama Tempat</label>
                    <input type="text" name="nama_tempat" id="nama_tempat"
                           class="form-control @error('nama_tempat') is-invalid @enderror"
                           value="{{ old('nama_tempat') }}"
                           placeholder="Masukkan nama tempat" required>
                    @error('nama_tempat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input alamat --}}
                <div class="mb-4">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat"
                              class="form-control @error('alamat') is-invalid @enderror"
                              rows="4" placeholder="Masukkan alamat lengkap"
                              required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input jenis makanan --}}
                <div class="mb-4">
                    <label for="jenis_makanan" class="form-label">Jenis Makanan</label>
                    <input type="text" name="jenis_makanan" id="jenis_makanan"
                           class="form-control @error('jenis_makanan') is-invalid @enderror"
                           value="{{ old('jenis_makanan') }}"
                           placeholder="Contoh: Makanan Tradisional" required>
                    @error('jenis_makanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input jam operasional --}}
                <div class="mb-4">
                    <label for="jam_operasional" class="form-label">Jam Operasional</label>
                    <input type="text" name="jam_operasional" id="jam_operasional"
                           class="form-control @error('jam_operasional') is-invalid @enderror"
                           value="{{ old('jam_operasional') }}"
                           placeholder="Contoh: 08.00 - 22.00 WIB" required>
                    @error('jam_operasional')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Peta untuk memilih koordinat lokasi --}}
                <div class="mb-4">
                    <label class="form-label">Pilih Lokasi pada Peta</label>
                    <p class="text-muted small">
                        Klik pada peta untuk menentukan lokasi tempat kuliner.
                    </p>

                    <div id="map-picker"
                         style="width: 100%; height: 350px; border-radius: 10px; z-index: 1;">
                    </div>
                </div>

                {{-- Input latitude --}}
                <div class="mb-4">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" name="latitude" id="latitude"
                           class="form-control @error('latitude') is-invalid @enderror"
                           value="{{ old('latitude') }}"
                           placeholder="Pilih titik pada peta" readonly required>
                    @error('latitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input longitude --}}
                <div class="mb-4">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" name="longitude" id="longitude"
                           class="form-control @error('longitude') is-invalid @enderror"
                           value="{{ old('longitude') }}"
                           placeholder="Pilih titik pada peta" readonly required>
                    @error('longitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol aksi --}}
                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-admin-primary">
                        Simpan Data
                    </button>

                    <a href="{{ route('admin.tempat-kuliner.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- JavaScript Leaflet lokal --}}
<script src="{{ asset('assets/leaflet/leaflet.js') }}"></script>

<script>
    // Membuat peta dengan titik awal Indonesia
    var mapPicker = L.map('map-picker').setView([-2.5489, 118.0149], 5);

    // Menampilkan peta OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapPicker);

    // Menyiapkan variabel penanda lokasi
    var marker;

    // Mengambil nilai koordinat lama jika tersedia
    var latitudeAwal = document.getElementById('latitude').value;
    var longitudeAwal = document.getElementById('longitude').value;

    // Menampilkan marker jika terdapat koordinat sebelumnya
    if (latitudeAwal && longitudeAwal) {
        marker = L.marker([latitudeAwal, longitudeAwal]).addTo(mapPicker);
        mapPicker.setView([latitudeAwal, longitudeAwal], 15);
    }

    // Mengambil koordinat ketika admin mengeklik peta
    mapPicker.on('click', function(event) {
        var latitude = event.latlng.lat.toFixed(7);
        var longitude = event.latlng.lng.toFixed(7);

        // Mengisi input koordinat secara otomatis
        document.getElementById('latitude').value = latitude;
        document.getElementById('longitude').value = longitude;

        // Memindahkan marker ke lokasi yang dipilih
        if (marker) {
            marker.setLatLng(event.latlng);
        } else {
            marker = L.marker(event.latlng).addTo(mapPicker);
        }

        // Menampilkan informasi koordinat
        marker.bindPopup('Lokasi dipilih').openPopup();
    });
</script>

@endsection