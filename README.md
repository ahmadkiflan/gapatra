# Website GAPATRA — TALL Stack + Filament

Website organisasi **Gerakan Prabowo Tani Sejahtera (GAPATRA)**: Tailwind CSS, Alpine.js, Laravel, Livewire, dan Filament sebagai panel admin. Warna dominan putih dengan palet utama `#1D4C3C`.

> **Status:** kode di folder `overlay/` ditulis tanpa bisa menjalankan Laravel/Filament (jaringan di sesi pembuatnya tertutup), jadi **belum diuji secara runtime**. Skrip `setup.sh` dan tes di `tests/Feature/PublicSiteTest.php` ada untuk memverifikasinya pada langkah pertama di komputer Anda. Nama folder generated Filament (v4) dapat sedikit berbeda antar versi.

## Isi

| Area | Keterangan |
|---|---|
| Halaman publik | Beranda, Tentang (visi, misi, filosofi logo), Program Unggulan, Struktur, Berita, Dokumen (AD/ART), Pendaftaran Anggota, Kontak |
| Admin (`/admin`) | Program, Pengurus, Berita (Markdown), Dokumen (unggah AD/ART), Pendaftar Anggota (status pending/approved/rejected), Pesan Kontak |
| Konten statis | `config/gapatra.php` (visi, misi, filosofi, bidang, kontak) — diambil dari PDF |
| Data | 7 program unggulan di-seed dari PDF (`ProgramSeeder`) |

## Memulai

```bash
bash setup.sh gapatra        # butuh internet: PHP 8.3+, Composer, Node 20+, Git
cd gapatra
php artisan make:filament-user
composer run dev
```

Letakkan logo asli di `public/images/logo.svg` (atau ganti referensi ke `.png`). Yang ada sekarang hanya placeholder.

## Hardening panel admin (lakukan sebelum production)

Edit `app/Providers/Filament/AdminPanelProvider.php`:

```php
use Filament\Auth\MultiFactor\App\AppAuthentication; // nama namespace bisa berbeda per versi, cek dokumentasi Filament

->path(env('ADMIN_PATH', 'admin'))                    // ganti ke jalur yang tidak umum di production
->multiFactorAuthentication([AppAuthentication::make()->recoverable()])  // 2FA (TOTP)
```

Tambahkan juga pada `User` model `implements FilamentUser` dan batasi akses:

```php
public function canAccessPanel(\Filament\Panel $panel): bool
{
    return $this->hasVerifiedEmail() /* && $this->is_admin */;
}
```

## Yang sudah diterapkan (security hardening)

- Header keamanan di semua halaman publik (`SecurityHeaders`): CSP, HSTS (saat HTTPS), X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, COOP.
- Formulir publik: validasi ketat, **honeypot**, **rate limit per IP** (5 percobaan / 15 menit), persetujuan data eksplisit (`consent_at`), tanpa NIK (minimisasi data).
- Isi berita memakai Markdown dengan `html_input: strip` dan `allow_unsafe_links: false` — mencegah XSS dari editor.
- Unduhan dokumen dibatasi rate dan hanya untuk dokumen `is_public`.
- `.env.production.example`: `APP_DEBUG=false`, cookie sesi `secure`/`http_only`/`same_site`, sesi terenkripsi, log harian.
- `deploy/nginx.conf.example`: TLS 1.2+, blok file sensitif, batas laju login admin, `server_tokens off`.
- CI: Pint, tes, `composer audit`, `npm audit`; Dependabot mingguan.

**Catatan jujur:** CSP saat ini mengizinkan `'unsafe-inline'` dan `'unsafe-eval'` pada script karena Livewire/Alpine membutuhkannya. Perketat dengan nonce setelah semuanya berjalan.

## Hubungkan ke GitHub

```bash
git remote add origin git@github.com:<akun>/gapatra-web.git
git push -u origin main
```

Lalu di GitHub:

1. **Settings → Branches**: lindungi `main` (wajib PR + CI hijau).
2. **Settings → Code security**: aktifkan Dependabot alerts, secret scanning, push protection.
3. **Settings → Environments → `production`**: tambahkan *required reviewers*.
4. **Secrets** untuk deploy: `SSH_HOST`, `SSH_USER`, `SSH_KEY`, `SSH_PORT` (opsional), `APP_PATH`.

Rilis production: `git tag v1.0.0 && git push --tags` → workflow `deploy.yml` membangun aset dan menjalankan `deploy/deploy.sh` di server.

## Siapkan server production

1. Server Linux dengan PHP 8.3 FPM, Nginx, MySQL/PostgreSQL, Composer, Git.
2. Clone repo ke `APP_PATH`, salin `.env.production.example` menjadi `.env`, isi `APP_KEY` (`php artisan key:generate`) dan kredensial DB (user DB berhak minimum).
3. Pasang TLS (certbot) dan vhost dari `deploy/nginx.conf.example`.
4. Izin: `storage` dan `bootstrap/cache` hanya bisa ditulis user PHP-FPM; `.env` mode `640`.
5. Queue worker (`php artisan queue:work`) lewat systemd/Supervisor; cron `* * * * * php artisan schedule:run`.
6. Cadangan database harian di luar server.
7. `php artisan make:filament-user` untuk akun admin pertama, lalu aktifkan 2FA.

## Ide fitur lanjutan

Galeri kegiatan, peta sebaran DPD/DPC/DPR, harga komoditas/kalender tanam, donasi/iuran transparan, notifikasi email persetujuan anggota, kartu anggota digital (QR), agenda kegiatan, dan multi-bahasa.

## Banner & media sosial dinamis (panel admin)

- **Banners** — unggah gambar latar untuk judul tiap halaman (Beranda, Tentang, Program, Struktur, Berita, Dokumen, Pendaftaran, Kontak). Beranda boleh punya beberapa banner yang bergantian otomatis. Halaman tanpa banner memakai banner "Semua halaman"; bila itu pun kosong, dipakai motif sawah bawaan.
- **Social links** — Instagram, Facebook, TikTok, YouTube, X, Threads, WhatsApp, Telegram, LinkedIn, situs web. Tampil di footer dan halaman Kontak; tautan WhatsApp juga dipakai tombol WhatsApp melayang. Hanya URL `http(s)://` yang ditampilkan.
- Pasang pada proyek yang sudah berjalan: `bash pasang-banner-sosmed.sh`. Instalasi baru lewat `setup.sh` sudah menyertakannya.

## Logo dinamis & menu dropdown

- **Logos** (admin) — unggah logo utama (header, footer, halaman Tentang) dan ikon tab browser (favicon). Format PNG/WebP/JPG, tanpa SVG demi keamanan. Opsi "Tampilkan teks GAPATRA." dapat dimatikan bila gambar logo sudah memuat nama. Tanpa logo terunggah, dipakai `public/images/logo.svg`.
- **Menu** — grup Tentang, Program, dan Informasi memakai dropdown (desktop) dan akordeon (seluler). Isi dropdown Program mengikuti data Program di admin; tautan anchor menuju bagian di halaman Tentang dan Struktur.
- Pasang pada proyek yang sudah berjalan: `bash pasang-logo-menu.sh`.

## Mode gelap

- Tombol bulan/matahari di header (desktop & menu seluler). Pilihan disimpan di browser (`localStorage`); kunjungan pertama mengikuti pengaturan sistem (`prefers-color-scheme`). Skrip di `<head>` menerapkan tema sebelum halaman tampil sehingga tidak berkedip.
- Warna memakai token semantik di `resources/css/app.css`: `fg` (teks), `surface` (kartu/formulir), `accent` (aksen hijau), serta `paper`, `line`, `mute`. Nilai gelapnya ada di blok `html.dark`. Gunakan `text-fg`/`bg-surface`/`text-accent` — bukan `text-ink`/`bg-white` — untuk elemen baru di atas latar halaman.
- Bagian hijau pekat (`bg-ink`) tetap sama di kedua mode.
