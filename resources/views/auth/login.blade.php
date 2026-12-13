<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    {{-- Mengatur tampilan responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - Kuliner Nusantara</title>

    {{-- Memanggil Bootstrap lokal --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    {{-- Memanggil CSS khusus halaman login --}}
    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
</head>
<body>

    {{-- Pembungkus halaman login --}}
    <div class="login-page">

        {{-- Kartu login --}}
        <div class="login-card">

            {{-- Logo Kuliner Nusantara --}}
            <div class="login-logo">
                <img
                    src="{{ asset('assets/images/logo.jpeg') }}"
                    alt="Logo Kuliner Nusantara"
                >
            </div>

            {{-- Judul dan keterangan login --}}
            <div class="login-header">
                <h2>Masuk</h2>
                <p>Gunakan akun admin Anda.</p>
            </div>

            {{-- Menampilkan pesan kesalahan --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Form login --}}
            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                {{-- Input username --}}
                <div class="mb-3">
                    <label for="username" class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                    >
                </div>

                {{-- Input password --}}
                <div class="mb-4">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                {{-- Tombol masuk --}}
                <button type="submit" class="btn-login">
                    Masuk
                </button>

            </form>

            {{-- Footer halaman login --}}
            <div class="login-footer">

                <p>
                    &copy; {{ date('Y') }} Kuliner Nusantara.
                </p>

                <a href="{{ route('home') }}">
                    Kembali ke Beranda
                </a>

            </div>

        </div>

    </div>

</body>
</html>