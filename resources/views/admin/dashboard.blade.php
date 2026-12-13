{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

{{-- Judul halaman --}}
@section('title', 'Dashboard')

{{-- Judul pada header admin --}}
@section('page-heading', 'Dashboard')

@section('content')

<div class="container-fluid">

    {{-- Sambutan administrator --}}
    <div class="dashboard-welcome mb-4">
        <h2>Dashboard Administrator</h2>

        <p>
            Selamat datang di halaman administrasi Kuliner Nusantara.
            Kelola data tempat kuliner dengan mudah melalui halaman ini.
        </p>
    </div>

    {{-- Informasi jumlah tempat kuliner --}}
    <div class="row">

        <div class="col-md-5 col-lg-4">

            <div class="card dashboard-card shadow-sm">

                <div class="card-body">

                    {{-- Judul informasi --}}
                    <h6 class="dashboard-label">
                        Total Tempat Kuliner
                    </h6>

                    {{-- Menampilkan jumlah data dari database --}}
                    <h2 class="dashboard-number">
                        {{ $jumlahTempat }}
                    </h2>

                    {{-- Tombol menuju halaman pengelolaan data --}}
                    <a href="{{ route('admin.tempat-kuliner.index') }}"
                       class="btn dashboard-button">
                        Kelola Data
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection