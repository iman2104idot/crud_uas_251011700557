@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<div class="container py-5">

    {{-- Judul halaman --}}
    <div class="text-center mb-5">
        <h2>Hubungi Kami</h2>
        <p class="text-muted">
            Punya pertanyaan, kritik, atau saran? Silakan hubungi kami.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi kesalahan --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulir Contact Us --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        {{-- Input nama --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                name="nama"
                                class="form-control"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap"
                                required>
                        </div>

                        {{-- Input nomor telepon --}}
                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text"
                                name="no_telepon"
                                class="form-control"
                                value="{{ old('no_telepon') }}"
                                placeholder="Masukkan nomor telepon"
                                required>
                        </div>

                        {{-- Input email --}}
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                placeholder="Masukkan alamat email"
                                required>
                        </div>

                        {{-- Pilihan kategori --}}
                        <div class="mb-3">
                            <label class="form-label">Kategori Pesan</label>

                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih kategori pesan</option>
                                <option value="Pertanyaan">Pertanyaan</option>
                                <option value="Kritik">Kritik</option>
                                <option value="Saran">Saran</option>
                                <option value="Kerja Sama">Kerja Sama</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        {{-- Input pesan --}}
                        <div class="mb-4">
                            <label class="form-label">Pesan</label>

                            <textarea name="pesan"
                                class="form-control"
                                rows="5"
                                placeholder="Tuliskan pesan Anda..."
                                required>{{ old('pesan') }}</textarea>
                        </div>

                        {{-- Tombol kirim --}}
                        <button type="submit" class="btn btn-primary w-100">
                            Kirim Pesan
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection