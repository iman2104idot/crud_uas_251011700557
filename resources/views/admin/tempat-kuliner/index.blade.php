{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

{{-- Judul halaman --}}
@section('title', 'Data Tempat Kuliner')

{{-- Judul header admin --}}
@section('page-heading', 'Data Tempat Kuliner')

@section('content')

<div class="container-fluid">

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Judul dan tombol aksi --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div class="admin-page-heading">
            <h2>Data Tempat Kuliner</h2>
            <p class="text-muted">Kelola seluruh data tempat kuliner.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            {{-- Tombol cetak PDF --}}
            <a href="{{ route('admin.laporan.pdf') }}" class="btn btn-pdf">
                Cetak PDF
            </a>

            {{-- Tombol tambah data --}}
            <a href="{{ route('admin.tempat-kuliner.create') }}" class="btn btn-admin-primary">
                + Tambah Tempat Kuliner
            </a>

        </div>

    </div>

    {{-- Tabel tempat kuliner --}}
    <div class="card admin-table-card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                {{-- ID tabel digunakan untuk mengaktifkan DataTables --}}
                <table id="tabelKuliner" class="table table-bordered table-hover align-middle">

                    {{-- Kepala tabel --}}
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Tempat</th>
                            <th>Gambar</th>
                            <th>Nama Tempat</th>
                            <th>Alamat</th>
                            <th>Jenis Makanan</th>
                            <th>Jam Operasional</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    {{-- Isi tabel --}}
                    <tbody>

                        @forelse ($tempatKuliners as $tempat)

                            <tr>

                                {{-- Nomor urut --}}
                                <td>{{ $loop->iteration }}</td>

                                {{-- ID tempat kuliner --}}
                                <td>{{ $tempat->id_tempat }}</td>

                               {{-- Gambar tempat --}}
<td>
    <img
        src="{{ \Illuminate\Support\Str::startsWith($tempat->gambar, ['http://', 'https://'])
            ? $tempat->gambar
            : asset('storage/' . $tempat->gambar) }}"
        alt="{{ $tempat->nama_tempat }}"
        class="admin-table-image"
    >
</td>

                                {{-- Nama tempat --}}
                                <td>{{ $tempat->nama_tempat }}</td>

                                {{-- Alamat --}}
                                <td>{{ $tempat->alamat }}</td>

                                {{-- Jenis makanan --}}
                                <td>{{ $tempat->jenis_makanan }}</td>

                                {{-- Jam operasional --}}
                                <td>{{ $tempat->jam_operasional }}</td>

                                {{-- Tombol aksi --}}
                                <td>
                                    <div class="d-flex gap-2">

                                        {{-- Tombol edit --}}
                                        <a
                                            href="{{ route('admin.tempat-kuliner.edit', $tempat->id_tempat) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        {{-- Form hapus --}}
                                        <form
                                            action="{{ route('admin.tempat-kuliner.destroy', $tempat->id_tempat) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            {{-- Pesan jika data kosong --}}
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Data tempat kuliner belum tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Informasi jumlah seluruh data --}}
            <div class="mt-3">
                <small class="text-muted">
                    Total data tempat kuliner: {{ $tempatKuliners->count() }} data.
                </small>
            </div>

        </div>
    </div>

</div>

@endsection