{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

{{-- Judul halaman --}}
@section('title', 'Edit Tempat Kuliner')

@section('page-heading', 'Edit Tempat Kuliner')

@section('content')

{{-- CSS Leaflet lokal --}}
<link rel="stylesheet" href="{{ asset('assets/leaflet/leaflet.css') }}">

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="admin-page-heading mb-4">
        <h2>Edit Tempat Kuliner</h2>
        <p class="text-muted">Perbarui informasi tempat kuliner.</p>
    </div>

    {{-- Kartu form edit --}}
    <div class="card admin-form-card shadow-sm">

        <div class="card-header">
            <h5>Formulir Edit Tempat Kuliner</h5>
            <small>Perbarui informasi yang diperlukan.</small>
        </div>

        <div class="card-body p-4">

            {{-- Form edit data --}}
            <form action="{{ route('admin.tempat-kuliner.update', $tempat->id_tempat) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Gambar lama --}}
                <div class="mb-4">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div>
                        <img src="{{ asset('storage/' . $tempat->gambar) }}"
                             alt="{{ $tempat->nama_tempat }}"
                             class="edit-preview-image">
                    </div>
                </div>

                {{-- Input gambar baru --}}
                <div class="mb-4">
                    <label for="gambar" class="form-label">Ganti Gambar</label>
                    <input type="file" name="gambar" id="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept="image/*">

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>
                </div>

                {{-- Input nama tempat --}}
                <div class="mb-4">
                    <label for="nama_tempat" class="form-label">Nama Tempat</label>
                    <input type="text" name="nama_tempat" id="nama_tempat"
                           class="form-control @error('nama_tempat') is-invalid @enderror"
                           value="{{ old('nama_tempat', $tempat->nama_tempat) }}"
                           required>
                    @error('nama_tempat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input alamat --}}
                <div class="mb-4">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="4"
                              class="form-control @error('alamat') is-invalid @enderror"
                              required>{{ old('alamat', $tempat->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input jenis makanan --}}
                <div class="mb-4">
                    <label for="jenis_makanan" class="form-label">Jenis Makanan</label>
                    <input type="text" name="jenis_makanan" id="jenis_makanan"
                           class="form-control @error('jenis_makanan') is-invalid @enderror"
                           value="{{ old('jenis_makanan', $tempat->jenis_makanan) }}"
                           required>
                    @error('jenis_makanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input jam operasional --}}
                <div class="mb-4">
                    <label for="jam_operasional" class="form-label">Jam Operasional</label>
                    <input type="text" name="jam_operasional" id="jam_operasional"
                           class="form-control @error('jam_operasional') is-invalid @enderror"
                           value="{{ old('jam_operasional', $tempat->jam_operasional) }}"
                           required>
                    @error('jam_operasional')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Peta untuk mengubah koordinat lokasi --}}
                <div class="mb-4">
                    <label class="form-label">Lokasi Tempat Kuliner</label>
                    <p class="text-muted small">
                        Klik peta untuk mengubah titik lokasi.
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
                           value="{{ old('latitude', $tempat->latitude) }}"
                           readonly required>
                    @error('latitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input longitude --}}
                <div class="mb-4">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" name="longitude" id="longitude"
                           class="form-control @error('longitude') is-invalid @enderror"
                           value="{{ old('longitude', $tempat->longitude) }}"
                           readonly required>
                    @error('longitude')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol aksi --}}
                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-admin-primary">
                        Simpan Perubahan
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
    // Mengambil koordinat tempat kuliner
    var latitude = document.getElementById('latitude').value;
    var longitude = document.getElementById('longitude').value;

    // Menentukan titik pusat peta
    var posisiAwal = (latitude && longitude)
        ? [parseFloat(latitude), parseFloat(longitude)]
        : [-2.5489, 118.0149];

    // Membuat peta
    var mapPicker = L.map('map-picker').setView(
        posisiAwal,
        (latitude && longitude) ? 15 : 5
    );

    // Menampilkan OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapPicker);

    // Membuat pin pada koordinat sebelumnya
    var marker = null;

    if (latitude && longitude) {
        marker = L.marker(posisiAwal).addTo(mapPicker);
    }

    // Memperbarui koordinat ketika peta diklik
    mapPicker.on('click', function(event) {
        var lat = event.latlng.lat.toFixed(7);
        var lng = event.latlng.lng.toFixed(7);

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Memindahkan atau membuat pin
        if (marker) {
            marker.setLatLng(event.latlng);
        } else {
            marker = L.marker(event.latlng).addTo(mapPicker);
        }

        marker.bindPopup('Lokasi diperbarui').openPopup();
    });
</script>

@endsection