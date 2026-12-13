{{-- Menggunakan layout utama website --}}
@extends('layouts.app')

{{-- Judul halaman --}}
@section('title', 'Detail Tempat Kuliner')

@section('content')

<div class="container my-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                {{-- Gambar tempat kuliner --}}
                <img
                    src="{{ \Illuminate\Support\Str::startsWith($tempat->gambar, ['http://', 'https://'])
                        ? $tempat->gambar
                        : asset('storage/' . $tempat->gambar) }}"
                    alt="{{ $tempat->nama_tempat }}"
                    class="card-img-top"
                    style="height: 300px; object-fit: cover;"
                >

                <div class="card-body p-4">

                    {{-- Nama tempat kuliner --}}
                    <h2 class="detail-title">
                        {{ $tempat->nama_tempat }}
                    </h2>

                    {{-- Jenis makanan --}}
                    <p class="text-muted">
                        {{ $tempat->jenis_makanan }}
                    </p>

                    {{-- Informasi alamat dan jam operasional --}}
                    <div class="detail-info">

                        <p>
                            <strong>Alamat:</strong><br>
                            {{ $tempat->alamat }}
                        </p>

                        <p class="mb-0">
                            <strong>Jam Operasional:</strong><br>
                            {{ $tempat->jam_operasional }}
                        </p>

                    </div>

                    {{-- Tombol kembali ke beranda --}}
                    <a href="{{ route('home') }}" class="btn-kembali d-inline-block mt-4">
                        Kembali
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
