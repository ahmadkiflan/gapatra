#!/usr/bin/env bash
# Memasang fitur Banner & Media Sosial dinamis.
# Jalankan dari folder utama proyek (yang berisi artisan):  bash pasang-banner-sosmed.sh
set -euo pipefail

[ -f artisan ] || { echo "Jalankan dari folder utama proyek (yang ada file artisan)."; exit 1; }

echo "==> 1/5 Migrasi database (tabel banners & social_links)"
php artisan migrate --force

echo "==> 2/5 Membuat resource admin Filament"
for M in Banner SocialLink; do
  php artisan make:filament-resource "$M" --generate --no-interaction \
    || echo "   (resource $M mungkin sudah ada — dilanjutkan)"
done

echo "==> 3/5 Menyalin form & tabel admin yang sudah disesuaikan"
cp -R _filament_kustom/app/. app/
rm -rf _filament_kustom

echo "==> 4/5 Tautan penyimpanan gambar"
php artisan storage:link 2>/dev/null || true

echo "==> 5/5 Membangun aset dan membersihkan cache"
rm -f public/hot
npm run build
php artisan optimize:clear

cat <<'EOF'

Selesai. Di panel admin sekarang ada menu "Banners" dan "Social links".
Jalankan: php artisan serve   lalu buka http://localhost:8000/admin
EOF
