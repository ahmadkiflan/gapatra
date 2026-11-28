<?php

return [
    'name' => 'Gerakan Prabowo Tani Sejahtera',
    'short' => 'GAPATRA',
    'tagline' => 'Petani Kuat, Pangan Berdaulat, Rakyat Sejahtera',
    'founded' => '20 Oktober 2026',

    // Jalur panel admin. Ganti lewat ADMIN_PATH di .env (mis. ADMIN_PATH=kelola-x7k2)
    'admin_path' => env('ADMIN_PATH', 'admin'),

    // Nomor WhatsApp format internasional tanpa tanda +
    'whatsapp' => '62818065646681',

    'prinsip' => ['Persatuan', 'Demokrasi organisasi', 'Integritas', 'Transparansi', 'Akuntabilitas', 'Kesetaraan anggota', 'Kepatuhan terhadap hukum'],

    'kegiatan' => [
        'Pendataan dan pemberdayaan petani',
        'Pendidikan, pelatihan, dan pendampingan pertanian',
        'Penguatan kelompok tani dan koperasi',
        'Pengembangan pemasaran serta pengolahan hasil pertanian',
        'Fasilitasi kemitraan, akses pasar, dan akses pembiayaan melalui lembaga yang berwenang',
        'Pengembangan pertanian modern, digital, dan berkelanjutan',
        'Advokasi aspirasi petani secara sah dan bertanggung jawab',
        'Kegiatan sosial, lingkungan, dan pengembangan masyarakat desa',
    ],

    'contact' => [
        'address' => 'Jl. Raya Bekasi KM 18 No. 35, Kel. Jatinegara, Kec. Cakung, Jakarta Timur, DKI Jakarta',
        'phones' => ['0818-065646681', '0812-1990994'],
        'email' => 'dppgapatra@gmail.com',
    ],

    'visi' => 'Terwujudnya petani Indonesia yang sejahtera, mandiri, modern, dan berdaya saing melalui penguatan ekonomi kerakyatan, kedaulatan pangan, serta pembangunan pertanian dan pedesaan yang berkelanjutan.',

    'misi' => [
        ['Meningkatkan Kesejahteraan Petani', 'Mendorong peningkatan pendapatan, perlindungan usaha tani, akses permodalan, serta kepastian pasar bagi petani dan keluarga petani.'],
        ['Memperkuat Ketahanan dan Kedaulatan Pangan', 'Mendukung peningkatan produksi pangan nasional, diversifikasi pangan lokal, dan penguatan peran petani dalam menjaga ketersediaan pangan masyarakat.'],
        ['Membangun Koperasi dan Ekonomi Kerakyatan', 'Mengembangkan koperasi tani, kelompok usaha bersama, kemitraan yang adil, serta rantai distribusi yang menguntungkan petani.'],
        ['Mendorong Modernisasi Pertanian', 'Memperluas penggunaan teknologi tepat guna, mekanisasi, pemasaran digital, dan inovasi pertanian sesuai kebutuhan petani.'],
        ['Mengembangkan Regenerasi Petani', 'Mendorong keterlibatan generasi muda, perempuan tani, kelompok tani, dan pelaku UMKM dalam sektor pertanian serta ekonomi pedesaan.'],
        ['Menjadi Mitra Strategis Pembangunan', 'Menjalin sinergi dengan pemerintah pusat dan daerah, lembaga legislatif, BUMN, dunia usaha, perguruan tinggi, dan komunitas tani.'],
        ['Mewujudkan Pertanian Berkelanjutan', 'Mengembangkan pertanian ramah lingkungan, konservasi tanah dan air, pengelolaan limbah pertanian, serta mitigasi risiko perubahan iklim.'],
    ],

    'filosofi_logo' => [
        ['Bendera Merah Putih', 'Melambangkan semangat nasionalisme, persatuan, dan komitmen untuk membangun Indonesia yang sejahtera.'],
        ['Padi Emas', 'Melambangkan kemakmuran, ketahanan pangan, dan kesejahteraan petani sebagai tulang punggung bangsa.'],
        ['Daun Hijau', 'Melambangkan pertumbuhan, regenerasi petani, kelestarian alam, dan harapan masa depan pertanian Indonesia yang berkelanjutan.'],
        ['Petani Sejahtera', 'Melambangkan perjuangan dan dedikasi petani sebagai pahlawan pangan, serta tekad GAPATRA untuk mewujudkan kesejahteraan petani.'],
        ['Cangkul / Alat Pertanian', 'Melambangkan kerja keras, produktivitas, dan semangat gotong royong dalam mengelola pertanian untuk masa depan bangsa.'],
    ],
    'makna_logo' => 'GAPATRA merupakan gerakan masyarakat tani yang berlandaskan semangat nasionalisme, kemandirian, dan kesejahteraan petani, untuk mewujudkan Indonesia yang maju, mandiri, dan sejahtera.',

    'bidang' => [
        'Organisasi dan Keanggotaan',
        'Pertanian dan Pemberdayaan Petani',
        'Ketahanan dan Kedaulatan Pangan',
        'Ekonomi, Koperasi, dan UMKM',
        'Investasi, Kemitraan, dan Pemasaran',
        'SDM, Pemuda, dan Pemberdayaan Perempuan',
        'Teknologi, Digitalisasi, dan Inovasi Pertanian',
        'Advokasi, Hukum, dan Perlindungan Petani',
        'Lingkungan Hidup dan Pertanian Berkelanjutan',
        'Hubungan Kelembagaan dan Kerja Sama Pemerintahan',
    ],

    'tingkat' => [
        ['DPP', 'Dewan Pengurus Pusat', 'Nasional'],
        ['DPD', 'Dewan Pengurus Daerah', 'Provinsi'],
        ['DPC', 'Dewan Pengurus Cabang', 'Kabupaten/Kota'],
        ['DPAC', 'Dewan Pengurus Anak Cabang', 'Kecamatan'],
        ['DPR', 'Dewan Pengurus Ranting', 'Desa/Kelurahan'],
    ],
];
