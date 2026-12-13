<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    {{-- Mengatur tampilan responsif --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman admin --}}
    <title>@yield('title') - Admin Kuliner Nusantara</title>

    {{-- Memanggil Bootstrap lokal --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    {{-- Memanggil CSS DataTables lokal --}}
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.bootstrap5.min.css') }}">

    {{-- Memanggil CSS utama website --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

    {{-- Pembungkus seluruh halaman admin --}}
    <div class="admin-wrapper">

        {{-- SIDEBAR ADMIN --}}
        <aside class="admin-sidebar" id="adminSidebar">

            {{-- Logo dan nama aplikasi --}}
            <div class="sidebar-brand">
                <h4>Kuliner Nusantara</h4>
                <small>Administrator</small>
            </div>

            {{-- Menu navigasi admin --}}
            <ul class="sidebar-menu">

                {{-- Menu dashboard --}}
                <li>
                    <a href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>
                </li>

                {{-- Menu pengelolaan tempat kuliner --}}
                <li>
                    <a href="{{ route('admin.tempat-kuliner.index') }}">
                        Kelola Tempat Kuliner
                    </a>
                </li>

                {{-- Menu Contact Us --}}
<li class="nav-item">
    <a href="{{ route('admin.contact.index') }}" class="nav-link">
        <i class="bi bi-envelope"></i>
        <span>Pesan Contact Us</span>
    </a>
</li>

            </ul>

            {{-- Tombol logout di bagian bawah sidebar --}}
            <div class="sidebar-logout">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        {{-- Lapisan gelap ketika sidebar dibuka di HP --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- BAGIAN KONTEN ADMIN --}}
        <div class="admin-main">

            {{-- Header halaman admin --}}
<header class="admin-header">

    <div class="admin-header-top">

        {{-- Bagian kiri: tombol dan judul halaman --}}
        <div class="admin-header-left">

            {{-- Tombol hamburger --}}
            <button
                type="button"
                class="admin-sidebar-toggle"
                id="sidebarToggle"
                aria-label="Buka menu"
                aria-controls="adminSidebar"
                aria-expanded="false">
                ☰
            </button>

            {{-- Judul halaman --}}
            <h5>@yield('page-heading', 'Dashboard')</h5>

        </div>

        {{-- Nama pengguna di sebelah kanan --}}
        <div class="admin-user-name">
            {{ Auth::user()->username ?? 'Administrator' }}
        </div>

    </div>
            </header>

            {{-- Konten setiap halaman admin --}}
            <main class="admin-content">
                @yield('content')
            </main>

            {{-- Footer admin --}}
            <footer class="admin-footer">
                <p>
                    &copy; {{ date('Y') }} Kuliner Nusantara.
                    All Rights Reserved.
                </p>
            </footer>

        </div>

    </div>

    {{-- JavaScript Bootstrap lokal --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    {{-- JavaScript DataTables lokal --}}
    <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>

    {{-- Integrasi DataTables Bootstrap 5 --}}
    <script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>

    {{-- JavaScript utama website --}}
    <script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>