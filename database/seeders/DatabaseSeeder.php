<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        CompanyProfile::create([
            'name' => 'PT. Surya Logam Universal',
            'tagline' => 'Supplier Logam dan Baja untuk Industri Indonesia',
            'about' => "PT. Surya Logam Universal adalah mitra terpercaya dan penyedia utama (supplier) berbagai macam produk logam dan baja berkualitas tinggi untuk kebutuhan industri, manufaktur, konstruksi, dan infrastruktur di Indonesia.\n\nDidirikan pada tahun 2014, kami telah mendedikasikan diri selama lebih dari satu dekade untuk menyediakan material logistik yang tangguh, presisi, dan sesuai dengan standar industri. Kami memahami bahwa material berkualitas adalah fondasi utama dari setiap proyek yang sukses. Oleh karena itu, PT. Surya Logam Universal hadir untuk memberikan solusi material terbaik dengan layanan yang andal dan kompetitif.",
            'vision' => 'Menjadi perusahaan terdepan dalam penyediaan produk stainless steel di Indonesia dengan fokus pada inovasi, kualitas, dan layanan pelanggan yang unggul.',
            'mission' => "Menyediakan produk stainless steel berkualitas tinggi yang memenuhi standar internasional.\nMembangun hubungan jangka panjang dengan pelanggan melalui layanan yang responsif dan terpercaya.\nBerkontribusi pada pengembangan industri stainless steel di Indonesia.",
            'founded_year' => '2014',
            'address' => 'Jl. Komp. Pergudangan Nusa Indah Blok B No. 62, RT.003/RW.003, Jurumudi, Kec. Benda, Kota Tangerang, Banten 15124',
            'phone' => '0811-9007-2002',
            'website' => 'www.suryalogam.com',
            'nib' => '8120212012692',
            'sppkp' => 'S-34PKP/WPJ.05/KP.0303/2014',
        ]);

        // [nama, foto, deskripsi, daftar item]
        $products = [
            ['Aluminium', 'siku', 'Profil, pipa, dan plat aluminium yang ringan dan tahan korosi.', ['Hollow', 'Pipa', 'Plat Strip', 'Siku', 'Plat Bordes', 'Round Bar', 'Square Bar', 'Plat 1100, 5052, 5083, 6061, 7075', 'Kawat Lunak']],
            ['Stainless Steel', 'pipa-stainless', 'Plat, batang, pipa, dan fitting stainless steel berbagai grade.', ['Plat SS 201, 304, 316L, 310S, 410', 'Plat Bordes SS 201, 304', 'Plat Lubang SS 201, 304', 'Round Bar SS 201, 304, 316L, 310S', 'Hexa Bar 201, 304', 'Square Bar 201, 304', 'UNP Bendingan dan Non Bendingan SS 304, 316', 'Siku SS 201, 304, 316L', 'Plat Strip SS 201, 304', 'Pipa Schedule SS, Fittings dan Flange 304/304L, 316/316L, 310S', 'Pipa Sanitary SS, Fittings dan Valve 304/304L, 316/316L', 'Pipa Ornamen SS 201, 304', 'Pipa Tubing SS 304/304L, 316/316L']],
            ['Kuningan', null, 'Batang kuningan berbagai penampang.', ['Round Bar (AS Bulat)', 'Hexa Bar (AS Segi Enam)', 'Flat Bar (Plat Strip)', 'Square Bar (AS Kotak)']],
            ['Round Bar Baja', null, 'Baja batang bulat untuk permesinan dan manufaktur.', ['S45C', 'SCM 440', 'AISI 4340', 'ST41']],
            ['Bronze', null, 'Material bronze untuk komponen industri.', ['Bronze LG2', 'Aluminium Bronze AB2']],
            ['Tembaga', null, 'Batang dan strip tembaga.', ['Round Bar', 'Bush Bar (Plat Strip)', 'Square Bar (AS Kotak)']],
            ['Galvanis', 'fitting', 'Pipa, sambungan, dan plat berlapis galvanis.', ['Pipa', 'Fittings', 'Flange', 'Plat Galvanis Lokfom']],
            ['Carbon Steel / Black Steel', 'pipa-baja', 'Pipa dan sambungan baja karbon.', ['Pipa', 'Fittings', 'Flange']],
            ['CuCrZr', null, 'Paduan tembaga, kromium, dan zirkonium.', ['Round Bar', 'Plat']],
        ];

        foreach ($products as [$name, $image, $description, $items]) {
            Product::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'items' => implode("\n", $items),
                'image' => $image ? "assets/img/$image.jpg" : null,
            ]);
        }

        // Artikel contoh, bisa diganti lewat halaman admin pada tahap berikutnya
        $articles = [
            ['Mengenal Perbedaan Stainless Steel 201 dan 304', 'plat', "Stainless steel 304 memiliki kandungan nikel lebih tinggi dibanding 201, sehingga ketahanan korosinya lebih baik.\n\nGrade 201 lebih ekonomis dan cocok untuk pemakaian dalam ruangan yang kering. Grade 304 lebih sesuai untuk area lembap dan peralatan makanan."],
            ['Tips Memilih Pipa untuk Kebutuhan Proyek', 'pipa-baja', "Sebelum memesan pipa, tentukan fluida yang dialirkan, tekanan kerja, suhu, dan lingkungan pemasangan.\n\nSesuaikan juga ukuran, ketebalan (schedule), dan jenis sambungan dengan gambar teknik proyek."],
            ['Pentingnya Quality Control Sebelum Pengiriman', 'gudang', "Kami menerapkan quality control atas barang yang masuk maupun keluar gudang sebelum pengiriman ke alamat customer.\n\nPemeriksaan mencakup kesesuaian jenis, ukuran, jumlah, dan kondisi fisik material."],
        ];

        foreach ($articles as [$title, $image, $content]) {
            Article::create(['title' => $title, 'slug' => Str::slug($title), 'content' => $content, 'image' => "assets/img/$image.jpg"]);
        }

        foreach (['gudang' => 'Gudang Penyimpanan', 'siku' => 'Siku Aluminium', 'flange' => 'Flange Stainless', 'fitting' => 'Fitting Pipa', 'hollow' => 'Hollow', 'flange-2' => 'Flange', 'pipa-baja' => 'Pipa Baja', 'pipa-stainless' => 'Pipa Stainless'] as $file => $title) {
            Gallery::create(['title' => $title, 'image' => "assets/img/$file.jpg"]);
        }
    }
}
