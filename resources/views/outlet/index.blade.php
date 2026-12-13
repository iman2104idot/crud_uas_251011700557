{{-- Menggunakan layout utama website --}}
@extends('layouts.app')

{{-- Judul halaman --}}
@section('title', 'Outlet')

{{-- Konten halaman --}}
@section('content')

{{-- CSS Leaflet lokal --}}
<link rel="stylesheet" href="{{ asset('assets/leaflet/leaflet.css') }}">

<div class="container py-5">

    {{-- Judul halaman --}}
    <div class="text-center mb-4">
        <h2>Lokasi Tempat Kuliner</h2>
        <p class="text-muted">
            Temukan berbagai tempat kuliner melalui peta di bawah ini.
        </p>
    </div>

    {{-- Kolom pencarian tempat kuliner --}}
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <label for="search-outlet" class="form-label">
                Cari Tempat Kuliner
            </label>

            <input type="text"
                   id="search-outlet"
                   class="form-control"
                   placeholder="Masukkan nama tempat kuliner...">

            {{-- Daftar hasil pencarian --}}
            <div id="search-results" class="list-group mt-2"></div>
        </div>
    </div>

    {{-- Area peta --}}
    <div id="map"
         style="width: 100%; height: 500px; border-radius: 12px; z-index: 1;">
    </div>

</div>

{{-- JavaScript Leaflet lokal --}}
<script src="{{ asset('assets/leaflet/leaflet.js') }}"></script>

<script>
    // Membuat peta dengan titik pusat Indonesia
    var map = L.map('map').setView([-2.5489, 118.0149], 5);

    // Menggunakan peta OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Mengambil data tempat kuliner dari database Laravel
    var tempatKuliners = @json($tempatKuliners);

    // Menyimpan marker berdasarkan data tempat kuliner
    var daftarMarker = [];

    // Fungsi mengamankan teks sebelum ditampilkan
    function escapeHtml(teks) {
        var elemen = document.createElement('div');
        elemen.textContent = teks ?? '';
        return elemen.innerHTML;
    }

    // Menampilkan marker pada peta
    tempatKuliners.forEach(function(tempat) {

        // Memastikan koordinat tersedia
        if (tempat.latitude !== null && tempat.longitude !== null) {

            // Membuat marker lokasi
            var marker = L.marker([
                parseFloat(tempat.latitude),
                parseFloat(tempat.longitude)
            ]).addTo(map);

            // Menambahkan informasi popup
            marker.bindPopup(
                '<strong>' + escapeHtml(tempat.nama_tempat) + '</strong><br>' +
                escapeHtml(tempat.alamat) + '<br>' +
                '<small>' + escapeHtml(tempat.jenis_makanan) + '</small>'
            );

            // Menyimpan data tempat dan marker
            daftarMarker.push({
                tempat: tempat,
                marker: marker
            });
        }
    });

    // Mengambil elemen pencarian
    var searchInput = document.getElementById('search-outlet');
    var searchResults = document.getElementById('search-results');

    // Menjalankan pencarian ketika pengguna mengetik
    searchInput.addEventListener('input', function() {

        // Mengambil kata kunci pencarian
        var keyword = this.value.toLowerCase().trim();

        // Mengosongkan hasil pencarian sebelumnya
        searchResults.innerHTML = '';

        // Menghentikan pencarian jika kolom kosong
        if (keyword === '') {
            return;
        }

        // Mencari tempat berdasarkan nama
        var hasil = daftarMarker.filter(function(item) {
            return (item.tempat.nama_tempat || '')
                .toLowerCase()
                .includes(keyword);
        });

        // Menampilkan pesan jika tidak ditemukan
        if (hasil.length === 0) {
            searchResults.innerHTML =
                '<div class="list-group-item text-muted">' +
                'Tempat kuliner tidak ditemukan.' +
                '</div>';
            return;
        }

        // Menampilkan daftar hasil pencarian
        hasil.forEach(function(item) {

            var tombol = document.createElement('button');

            tombol.type = 'button';
            tombol.className = 'list-group-item list-group-item-action';
            tombol.textContent = item.tempat.nama_tempat;

            // Mengarahkan peta ketika hasil diklik
            tombol.addEventListener('click', function() {

                var posisi = item.marker.getLatLng();

                // Memusatkan peta pada lokasi pilihan
                map.flyTo(posisi, 16);

                // Membuka informasi marker
                item.marker.openPopup();

                // Mengosongkan hasil pencarian
                searchResults.innerHTML = '';

                // Mengisi kolom dengan nama tempat terpilih
                searchInput.value = item.tempat.nama_tempat;
            });

            searchResults.appendChild(tombol);
        });
    });
</script>

@endsection