// Menjalankan kode setelah seluruh HTML selesai dimuat
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil seluruh form logout admin
    const logoutForms = document.querySelectorAll('form[action*="/admin/logout"]');

    // Memberikan konfirmasi sebelum logout
    logoutForms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            // Menampilkan konfirmasi kepada pengguna
            const konfirmasi = confirm('Apakah Anda yakin ingin logout?');

            // Membatalkan logout jika pengguna memilih Cancel
            if (!konfirmasi) {
                event.preventDefault();
            }

        });

    });

});

/* =====================================
   KONFIGURASI DATATABLES
===================================== */

// Menunggu halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen tabel tempat kuliner
    const tabelKuliner = document.querySelector('#tabelKuliner');

    // Memeriksa apakah tabel tersedia
    if (tabelKuliner) {

        // Mengaktifkan DataTables
        new DataTable(tabelKuliner, {

            // Jumlah data yang ditampilkan
            pageLength: 5,

            // Pilihan jumlah data per halaman
            lengthMenu: [5, 10, 25, 50],

            // Pengaturan bahasa Indonesia
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data tempat kuliner",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    }
});

/* =====================================
   MENU SIDEBAR RESPONSIVE ADMIN
===================================== */

// Mengambil elemen tombol sidebar
const sidebarToggle = document.getElementById('sidebarToggle');

// Mengambil elemen sidebar
const adminSidebar = document.getElementById('adminSidebar');

// Mengambil lapisan gelap
const sidebarOverlay = document.getElementById('sidebarOverlay');

// Fungsi membuka dan menutup sidebar
if (sidebarToggle && adminSidebar && sidebarOverlay) {

    // Fungsi membuka sidebar
    function openSidebar() {
        adminSidebar.classList.add('active');
        sidebarOverlay.classList.add('active');
        document.body.classList.add('sidebar-open');

        sidebarToggle.setAttribute('aria-expanded', 'true');
    }

    // Fungsi menutup sidebar
    function closeSidebar() {
        adminSidebar.classList.remove('active');
        sidebarOverlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');

        sidebarToggle.setAttribute('aria-expanded', 'false');
    }

    // Ketika tombol garis tiga diklik
    sidebarToggle.addEventListener('click', function () {

        // Memeriksa apakah sidebar sedang terbuka
        if (adminSidebar.classList.contains('active')) {
            closeSidebar();
        } else {
            openSidebar();
        }

    });

    // Menutup sidebar ketika area gelap diklik
    sidebarOverlay.addEventListener('click', closeSidebar);

    // Menutup sidebar ketika tombol Escape ditekan
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeSidebar();
        }

    });

    // Menutup sidebar ketika salah satu menu dipilih
    adminSidebar.querySelectorAll('.sidebar-menu a').forEach(function (menu) {

        menu.addEventListener('click', function () {
            closeSidebar();
        });

    });

}