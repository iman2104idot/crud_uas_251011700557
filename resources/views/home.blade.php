{{-- Menggunakan layout utama website --}}
@extends('layouts.app')

{{-- Judul halaman --}}
@section('title', 'Beranda')

@section('content')

{{-- Bagian banner utama --}}
<section class="hero-section py-5">
    <div class="container text-center">

        <h1>Jelajahi Kuliner Nusantara</h1>

        <p>
            Temukan berbagai tempat kuliner menarik
            dengan beragam pilihan makanan.
        </p>

    </div>
</section>

{{-- Daftar tempat kuliner --}}
<section class="container my-5">

    <h2 class="section-title mb-4">
        Daftar Tempat Kuliner
    </h2>

    {{-- Form pencarian tempat kuliner --}}
    <form action="{{ route('home') }}" method="GET" class="mb-4">

        <div class="row">

            <div class="col-md-6">

                {{-- Input pencarian --}}
                <input
                    type="text"
                    name="keyword"
                    class="form-control"
                    placeholder="Cari nama tempat kuliner..."
                    value="{{ $keyword }}"
                >

            </div>

            <div class="col-md-3 mt-2 mt-md-0">

                {{-- Tombol cari --}}
                <button type="submit" class="btn btn-dark">
                    Cari
                </button>

                {{-- Tombol reset --}}
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    Reset
                </a>

            </div>

        </div>

    </form>

    {{-- Daftar kartu tempat kuliner --}}
    <div class="row">

        @forelse ($tempatKuliners as $tempat)

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow-sm">

                    {{-- Gambar tempat kuliner --}}
                    <img
                        src="{{ \Illuminate\Support\Str::startsWith($tempat->gambar, ['http://', 'https://'])
                            ? $tempat->gambar
                            : asset('storage/' . $tempat->gambar) }}"
                        alt="{{ $tempat->nama_tempat }}"
                        class="card-img-top"
                        style="height: 220px; object-fit: cover;"
                    >

                    <div class="card-body">

                        {{-- Nama tempat --}}
                        <h5 class="card-title">
                            {{ $tempat->nama_tempat }}
                        </h5>

                        {{-- Jenis makanan --}}
                        <p class="text-muted">
                            {{ $tempat->jenis_makanan }}
                        </p>

                        {{-- Alamat --}}
                        <p class="card-text">
                            {{ $tempat->alamat }}
                        </p>

                        {{-- Jam operasional --}}
                        <p class="card-text">
                            <strong>Jam Operasional:</strong>
                            {{ $tempat->jam_operasional }}
                        </p>

                        {{-- Tombol detail --}}
                        <a
                            href="{{ route('tempat-kuliner.detail', $tempat->id_tempat) }}"
                            class="btn btn-dark btn-sm"
                        >
                            Lihat Detail
                        </a>

                    </div>

                </div>

            </div>

        @empty

            {{-- Pesan jika data tidak ditemukan --}}
            <div class="col-12 text-center py-4">

                <h5>Data tempat kuliner tidak ditemukan.</h5>

                <p class="text-muted">
                    Silakan coba kata kunci pencarian lainnya.
                </p>

            </div>

        @endforelse

    </div>

    {{-- Pagination website publik --}}
    <div class="d-flex justify-content-center mt-4">

        {{ $tempatKuliners->links() }}

    </div>

</section>

@endsection
