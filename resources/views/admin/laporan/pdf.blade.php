<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Tempat Kuliner</title>

    <style>
        /* Mengatur tampilan dokumen PDF */
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        /* Judul laporan */
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        /* Keterangan laporan */
        .tanggal {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Mengatur tabel laporan */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Mengatur garis dan jarak tabel */
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        /* Warna kepala tabel */
        th {
            background-color: #ddd;
            text-align: center;
        }

        /* Mengatur gambar */
        img {
            width: 70px;
            height: 50px;
        }
    </style>
</head>
<body>

    {{-- Judul laporan --}}
    <h2>LAPORAN DATA TEMPAT KULINER</h2>

    {{-- Tanggal pembuatan laporan --}}
    <p class="tanggal">
        Dicetak pada: {{ date('d-m-Y') }}
    </p>

    {{-- Tabel data tempat kuliner --}}
    <table>
        <thead>
            <tr>
                <th>ID Tempat</th>
                <th>Gambar</th>
                <th>Nama Tempat</th>
                <th>Alamat</th>
                <th>Jenis Makanan</th>
                <th>Jam Operasional</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tempatKuliners as $tempat)
                <tr>

                    {{-- Menampilkan ID tempat --}}
                    <td>{{ $tempat->id_tempat }}</td>

                    {{-- Menampilkan gambar tempat kuliner --}}
                    <td>
                        <img
                            src="{{ public_path('storage/' . $tempat->gambar) }}"
                            alt="Gambar Kuliner"
                        >
                    </td>

                    {{-- Menampilkan nama tempat --}}
                    <td>{{ $tempat->nama_tempat }}</td>

                    {{-- Menampilkan alamat --}}
                    <td>{{ $tempat->alamat }}</td>

                    {{-- Menampilkan jenis makanan --}}
                    <td>{{ $tempat->jenis_makanan }}</td>

                    {{-- Menampilkan jam operasional --}}
                    <td>{{ $tempat->jam_operasional }}</td>

                </tr>
            @empty

                {{-- Pesan jika belum ada data --}}
                <tr>
                    <td colspan="6" style="text-align: center;">
                        Belum ada data tempat kuliner.
                    </td>
                </tr>

            @endforelse
        </tbody>
    </table>

</body>
</html>