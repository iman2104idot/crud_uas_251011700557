@extends('layouts.admin')

@section('title', 'Pesan Contact Us')

@section('page-heading', 'Pesan Contact Us')

@section('content')

<div class="container-fluid">

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel pesan masuk --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h5 class="mb-3">Daftar Pesan Pengunjung</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Kategori</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($messages as $message)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $message->nama }}</td>
                                <td>{{ $message->no_telepon }}</td>
                                <td>{{ $message->email }}</td>
                                <td>{{ $message->kategori }}</td>
                                <td>{{ $message->pesan }}</td>
                                <td>{{ $message->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    <form action="{{ route('admin.contact.destroy', $message->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada pesan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Navigasi halaman --}}
            {{ $messages->links() }}

        </div>
    </div>

</div>

@endsection