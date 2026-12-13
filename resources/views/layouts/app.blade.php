<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <!-- Mengatur tampilan agar responsif di berbagai perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Judul halaman dapat diatur dari setiap halaman -->
    <title>@yield('title') - Kuliner Nusantara</title>

    <!-- Memanggil CSS Bootstrap lokal -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Memanggil CSS utama website -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

    <!-- Navbar website -->
   <nav class="navbar navbar-expand-lg navbar-dark navbar-kuliner">
        <div class="container">

            <!-- Logo atau nama website -->
            {{-- Logo website Kuliner Nusantara --}}
<a class="navbar-brand" href="{{ route('home') }}">
    <img
        src="{{ asset('assets/images/logo.jpeg') }}"
        alt="Logo Kuliner Nusantara"
        class="navbar-logo"
    >
</a>

            <!-- Tombol navigasi untuk perangkat mobile -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu navigasi -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

    {{-- Menu Beranda --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
    </li>

    {{-- Menu Outlet --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('outlet') }}">Outlet</a>
    </li>

    {{-- Menu Contact Us --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
    </li>

    {{-- Menu Admin --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('login') }}">Admin</a>
    </li>

</ul>
            </div>
        </div>
    </nav>

    <!-- Bagian konten halaman -->
    <main>
        @yield('content')
    </main>

    <!-- Footer website -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">
            &copy; {{ date('Y') }} Kuliner Nusantara
        </p>
    </footer>

    <!-- Memanggil JavaScript Bootstrap lokal -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- JavaScript tambahan -->
    <script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>