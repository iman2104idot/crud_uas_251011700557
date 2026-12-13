<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TempatKulinerSeeder extends Seeder
{
    public function run(): void
    {
        // URL gambar makanan ilustratif
        $gambar = [
            'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600',
            'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600',
            'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600',
            'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600',
            'https://images.unsplash.com/photo-1547592180-85f173990554?w=600',
        ];

        // Data 60 tempat kuliner Jabodetabek.
        // Koordinat merupakan perkiraan lokasi dan perlu diverifikasi.
        $data = [

            // BOGOR (15 DATA)
            ['Kedai Kita', 'Jl. Pangrango No. 21, Bogor Tengah', 'Pizza dan makanan Barat', '10.00-22.00', -6.5888, 106.7995],
            ['Gurih 7', 'Jl. Raya Pajajaran No. 102, Bogor Utara', 'Masakan Sunda', '10.00-21.00', -6.5805, 106.8170],
            ['Macaroni Panggang', 'Jl. Salak No. 24, Bogor Tengah', 'Pasta dan makanan Barat', '07.00-22.00', -6.5905, 106.8015],
            ['Asinan Gedung Dalam', 'Jl. Siliwangi No. 27C, Bogor Timur', 'Asinan Bogor', '08.00-17.00', -6.6100, 106.8140],
            ['Soto Kuning Pak Yusup', 'Jl. Suryakencana, Bogor Tengah', 'Soto kuning', '07.00-17.00', -6.6040, 106.7990],
            ['Doclang 21', 'Jl. Pasir Kuda, Bogor Barat', 'Doclang', '07.00-14.00', -6.6030, 106.7770],
            ['Bapatong', 'Jl. Pangrango, Bogor Tengah', 'Bapatong', '10.00-21.00', -6.5900, 106.8010],
            ['Toge Goreng Mang Gebro', 'Jl. Pengadilan, Bogor Tengah', 'Toge goreng', '08.00-16.00', -6.5950, 106.7940],
            ['Death by Chocolate', 'Jl. Ciremai No. 22, Bogor Tengah', 'Dessert dan cokelat', '10.00-22.00', -6.5900, 106.8050],
            ['Rumah Air Bogor', 'Bogor Nirwana Residence, Bogor Selatan', 'Masakan Sunda', '10.00-21.00', -6.6380, 106.8040],
            ['Saung Pak Ewok', 'Jl. Taman Kencana, Bogor Tengah', 'Soto dan makanan Nusantara', '10.00-21.00', -6.5860, 106.8000],
            ['Roti Unyil Venus', 'Jl. Pajajaran No. 1, Bogor Timur', 'Roti dan kue', '06.00-21.00', -6.6080, 106.8150],
            ['Cimory Riverside', 'Jl. Raya Puncak KM 76, Cisarua', 'Makanan Barat dan Nusantara', '08.00-21.00', -6.7020, 106.9320],
            ['Nicole Kitchen', 'Jl. Raya Cipanas, Puncak', 'Makanan Barat dan Asia', '10.00-21.00', -6.7010, 106.9660],
            ['Warung Nasi Ampera Bogor', 'Jl. Raya Pajajaran, Bogor Utara', 'Masakan Sunda', '09.00-21.00', -6.5790, 106.8160],

            // DEPOK (15 DATA)
            ['Waroeng SS Margonda', 'Jl. Margonda Raya, Beji, Depok', 'Aneka sambal dan lauk', '10.00-22.00', -6.3720, 106.8310],
            ['Soto Bu Tjondro', 'Jl. Margonda Raya, Beji, Depok', 'Soto dan masakan Jawa', '09.00-21.00', -6.3700, 106.8320],
            ['Pondok Laras', 'Jl. Akses UI, Cimanggis, Depok', 'Masakan Sunda', '10.00-21.00', -6.3620, 106.8460],
            ['Saung Talaga', 'Jl. Raya Sawangan, Depok', 'Masakan Sunda', '10.00-21.00', -6.4030, 106.7830],
            ['Warung Pasta Depok', 'Jl. Margonda Raya, Beji, Depok', 'Pasta dan pizza', '10.00-22.00', -6.3690, 106.8310],
            ['Mie Gacoan Margonda', 'Jl. Margonda Raya, Beji, Depok', 'Mie pedas', '10.00-23.00', -6.3720, 106.8300],
            ['Bebek Kaleyo Depok', 'Jl. Margonda Raya, Depok', 'Bebek goreng', '10.00-22.00', -6.3750, 106.8320],
            ['Ayam Bakar Christina', 'Jl. Margonda Raya, Depok', 'Ayam bakar', '10.00-21.00', -6.3740, 106.8290],
            ['Betawi Ngoempoel', 'Jl. Tanah Baru, Beji, Depok', 'Masakan Betawi', '10.00-21.00', -6.3900, 106.8060],
            ['Omah Simbah Resto', 'Grand Depok City, Cilodong', 'Masakan Jawa', '10.00-21.00', -6.4420, 106.8380],
            ['Pecak Bu Lilis', 'Pancoran Mas, Depok', 'Pecak ikan', '10.00-20.00', -6.3990, 106.7950],
            ['LAOBAN Depok', 'Jl. Margonda Raya, Beji, Depok', 'Kopitiam', '10.00-22.00', -6.3680, 106.8320],
            ['Dapoer Djoeang', 'Jl. Raya Jakarta-Bogor, Depok', 'Masakan Nusantara', '10.00-21.00', -6.4310, 106.8500],
            ['Sambal Bakar Indonesia Depok', 'Jl. Raya Sawangan, Depok', 'Ayam dan sambal', '10.00-22.00', -6.4050, 106.7860],
            ['de Clan Resto', 'Jl. Tole Iskandar, Depok', 'Masakan Nusantara', '10.00-22.00', -6.4100, 106.8300],

            // TANGERANG (15 DATA)
            ['Laksa Benteng', 'Jl. Mochammad Yamin, Tangerang', 'Laksa Tangerang', '08.00-17.00', -6.1750, 106.6290],
            ['Soto Betawi H. Mamat', 'Jl. Kisamaun, Tangerang', 'Soto Betawi', '10.00-22.00', -6.1770, 106.6300],
            ['Talaga Sampireun Bintaro', 'Bintaro, Tangerang Selatan', 'Masakan Sunda', '10.00-22.00', -6.2760, 106.7300],
            ['Gubug Makan Mang Engking BSD', 'BSD City, Tangerang Selatan', 'Masakan Sunda', '10.00-21.00', -6.3020, 106.6700],
            ['Remaja Kuring', 'Serpong, Tangerang Selatan', 'Masakan Sunda', '10.00-22.00', -6.2930, 106.6670],
            ['Bambu Oju Seafood', 'Tangerang', 'Seafood', '10.00-22.00', -6.1800, 106.6300],
            ['Pasar Lama Tangerang', 'Jl. Kisamaun, Tangerang', 'Aneka kuliner kaki lima', '16.00-23.00', -6.1770, 106.6300],
            ['Sate H. Ishak', 'Tangerang', 'Sate kambing dan ayam', '17.00-23.00', -6.1780, 106.6320],
            ['Ikan Bakar Cianjur BSD', 'BSD City, Tangerang Selatan', 'Ikan bakar', '10.00-22.00', -6.3000, 106.6680],
            ['Mie Ayam Bangka 99', 'Tangerang', 'Mie ayam', '09.00-21.00', -6.1800, 106.6350],
            ['Bebek Kaleyo BSD', 'BSD City, Tangerang Selatan', 'Bebek goreng', '10.00-22.00', -6.3010, 106.6740],
            ['Sushi Tei BSD', 'AEON Mall BSD, Tangerang Selatan', 'Sushi Jepang', '10.00-22.00', -6.3030, 106.6410],
            ['The Breeze Food Market', 'The Breeze BSD, Tangerang Selatan', 'Aneka makanan', '10.00-22.00', -6.3010, 106.6520],
            ['Warung Tuman', 'BSD City, Tangerang Selatan', 'Masakan Nusantara', '10.00-17.00', -6.3030, 106.6600],
            ['Serba Food Alam Sutera', 'Alam Sutera, Tangerang', 'Aneka makanan', '10.00-22.00', -6.2410, 106.6530],

            // BEKASI (15 DATA)
            ['Bandar Djakarta Bekasi', 'Summarecon Mall Bekasi', 'Seafood', '10.00-22.00', -6.2240, 107.0000],
            ['Raja Sunda Bekasi', 'Jl. Jend. Ahmad Yani, Bekasi', 'Masakan Sunda', '10.00-22.00', -6.2420, 106.9930],
            ['Bebek Kaleyo Bekasi', 'Jl. KH Noer Ali, Bekasi', 'Bebek goreng', '10.00-22.00', -6.2380, 106.9900],
            ['Waroeng Steak Bekasi', 'Jl. Jend. Ahmad Yani, Bekasi', 'Steak', '11.00-22.00', -6.2410, 106.9950],
            ['Mie Gacoan Bekasi', 'Jl. Ir. H. Juanda, Bekasi', 'Mie pedas', '10.00-23.00', -6.2380, 107.0010],
            ['Bakmi GM Bekasi', 'Summarecon Mall Bekasi', 'Bakmi', '10.00-22.00', -6.2240, 107.0010],
            ['Sate Maranggi Haji Yetty', 'Jl. Raya Cibitung, Bekasi', 'Sate maranggi', '10.00-21.00', -6.2650, 107.1050],
            ['Soto Tangkar Pak Kus', 'Bekasi Timur', 'Soto tangkar', '09.00-20.00', -6.2450, 107.0120],
            ['Nasi Uduk Betawi Bekasi', 'Jl. Cut Mutia, Bekasi Timur', 'Nasi uduk', '17.00-23.00', -6.2500, 107.0150],
            ['Ayam Bakar Wong Solo Bekasi', 'Jl. Jend. Ahmad Yani, Bekasi', 'Ayam bakar', '10.00-22.00', -6.2400, 106.9950],
            ['Gubug Makan Mang Engking Bekasi', 'Bekasi', 'Masakan Sunda', '10.00-21.00', -6.2500, 107.0000],
            ['Ta Wan Summarecon Bekasi', 'Summarecon Mall Bekasi', 'Chinese food', '10.00-22.00', -6.2240, 107.0020],
            ['Solaria Bekasi', 'Grand Metropolitan Mall, Bekasi', 'Aneka makanan', '10.00-22.00', -6.2480, 106.9730],
            ['Sushi Tei Bekasi', 'Summarecon Mall Bekasi', 'Sushi Jepang', '10.00-22.00', -6.2250, 107.0000],
            ['Penyetan Cok Bekasi', 'Bekasi Selatan', 'Penyetan dan sambal', '10.00-22.00', -6.2500, 106.9900],
        ];

        // Memasukkan atau memperbarui data berdasarkan nama tempat.
        // Data Jakarta yang sudah ada tidak akan dihapus.
        foreach ($data as $index => $item) {
            DB::table('tempat_kuliners')->updateOrInsert(
                ['nama_tempat' => $item[0]],
                [
                    'gambar' => $gambar[$index % count($gambar)],
                    'alamat' => $item[1],
                    'jenis_makanan' => $item[2],
                    'jam_operasional' => $item[3],
                    'latitude' => $item[4],
                    'longitude' => $item[5],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}