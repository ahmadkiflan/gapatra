<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['GAPATRA Berdaya', 'Pemberdayaan dan Kesejahteraan Petani', 'Pendataan petani dan pemetaan kebutuhan usaha tani, pendampingan akses pupuk, benih, alat pertanian dan pembiayaan melalui saluran resmi, advokasi persoalan petani, serta pengembangan kelompok tani produktif.', 'Terbentuknya kelompok petani dampingan di setiap wilayah kabupaten/kota.'],
            ['GAPATRA Pangan', 'Penguatan Produksi dan Ketahanan Pangan', 'Gerakan tanam pangan dan pemanfaatan lahan produktif, pengembangan pekarangan pangan keluarga, kemitraan penyerapan hasil panen, dan pengembangan cadangan pangan masyarakat sesuai kebutuhan daerah.', 'Bertambahnya produksi pangan, akses pasar, dan ketersediaan pangan di wilayah binaan.'],
            ['GAPATRA Koperasi', 'Koperasi Tani dan Ekonomi Kerakyatan', 'Fasilitasi pembentukan atau penguatan koperasi tani, pengadaan sarana produksi secara kolektif, pemasaran hasil panen bersama untuk memperkuat posisi tawar, dan pengembangan pengolahan hasil pertanian bernilai tambah.', 'Terbentuknya unit usaha bersama yang transparan dan berkelanjutan.'],
            ['GAPATRA Digital', 'Digitalisasi dan Modernisasi Pertanian', 'Pelatihan pemasaran hasil panen melalui platform digital, pengembangan katalog produk petani dan UMKM, pengenalan teknologi pertanian tepat guna, serta literasi keuangan digital dan pencatatan usaha.', 'Petani mampu memasarkan produk dan mengelola usaha secara lebih efisien.'],
            ['GAPATRA Muda', 'Regenerasi Petani dan Wirausaha Desa', 'Pelatihan kewirausahaan pertanian bagi pemuda, inkubasi usaha tani, peternakan, perikanan dan pengolahan pangan, beasiswa atau kemitraan pelatihan melalui lembaga terkait, serta pendampingan usaha bagi perempuan tani dan keluarga petani.', 'Lahirnya wirausaha muda yang mampu menciptakan nilai tambah dan lapangan kerja.'],
            ['GAPATRA Desa Lestari', 'Pertanian Hijau dan Ketahanan Desa', 'Edukasi konservasi tanah, air, dan lingkungan, pengolahan kompos dan pemanfaatan limbah organik, pengembangan pertanian adaptif terhadap perubahan iklim, serta gerakan penghijauan.', 'Meningkatnya kesadaran lingkungan dan ketahanan usaha tani.'],
            ['GAPATRA Mitra Pembangunan', 'Kemitraan, Advokasi, dan Aspirasi Petani', 'Forum dialog petani dengan pemerintah dan pemangku kepentingan, penyusunan rekomendasi kebijakan berbasis kebutuhan lapangan, kerja sama dengan BUMN, swasta, perguruan tinggi, dan lembaga pembiayaan, serta pemantauan tindak lanjut aspirasi.', 'Terbukanya akses kemitraan dan meningkatnya penyelesaian persoalan petani.'],
        ];

        foreach ($programs as $i => [$name, $subtitle, $desc, $target]) {
            Program::updateOrCreate(
                ['slug' => str($name)->slug()->toString()],
                ['name' => $name, 'subtitle' => $subtitle, 'description' => $desc, 'target' => $target, 'sort_order' => $i + 1, 'is_active' => true],
            );
        }
    }
}
