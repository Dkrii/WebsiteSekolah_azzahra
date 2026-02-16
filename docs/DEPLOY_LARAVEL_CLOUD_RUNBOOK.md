# Deploy Runbook - Laravel Cloud (Website Sekolah)

Dokumen ini adalah alur deploy production untuk project Laravel ini dengan target Laravel Cloud.

## 1. Target Arsitektur

1. App: Laravel Cloud (region Singapore `ap-southeast-1`).
2. Database: Managed MySQL/PostgreSQL dari Laravel Cloud.
3. Asset upload (foto pendaftaran, galeri, thumbnail): Object Storage (S3-compatible).
4. Domain: custom domain sekolah + SSL aktif.

## 2. Persiapan Lokal (Wajib)

1. Pastikan branch deploy sudah benar (`main` atau branch release).
2. Pastikan lock file dependency ikut tercommit.
3. Jalankan test sebelum push:

```bash
php artisan test
```

4. Build frontend lokal untuk verifikasi:

```bash
npm ci
npm run production
```

5. Folder `dist/` tidak dipakai untuk deploy production Laravel Cloud.

## 3. Persiapan Akun & Infrastruktur

1. Buat/siapkan akun Laravel Cloud.
2. Siapkan repository Git (GitHub/GitLab/Bitbucket) yang akan dihubungkan.
3. Siapkan domain utama, misalnya `sekolahanda.sch.id`.
4. Siapkan akun email SMTP production (contoh: Google Workspace, Mailgun, Brevo, dsb).

## 4. Buat App di Laravel Cloud

1. Create Application dari repository project ini.
2. Pilih region deploy: `ap-southeast-1` (Singapore).
3. Tambahkan resource Database (MySQL/Postgres).
4. Tambahkan object storage bucket (untuk file upload).
5. Jika nanti pakai queue async, tambah Redis.

## 5. Environment Variables Production

Set minimal variabel berikut di Laravel Cloud:

```env
APP_NAME="Nama Sekolah"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainsekolahanda.com

LOG_CHANNEL=stack
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=...
MAIL_FROM_NAME="${APP_NAME}"

FILESYSTEM_DISK=local
PUBLIC_DISK_DRIVER=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=...
AWS_BUCKET=...
AWS_ENDPOINT=...
AWS_URL=...
AWS_USE_PATH_STYLE_ENDPOINT=false
```

Anda juga bisa memakai template siap isi dari file root project: `.env.production.example`.

Tambahkan juga variabel profil sekolah sesuai `.env.example`:

```env
SCHOOL_INSTAGRAM_URL=...
SCHOOL_TIKTOK_URL=...
SCHOOL_FACEBOOK_URL=...
SCHOOL_YOUTUBE_URL=...
SCHOOL_WHATSAPP_NUMBER=...
SCHOOL_EMAIL=...
SCHOOL_MAPS_URL=...
SCHOOL_BROCHURE_PATH=storage/images/brosur.jpeg
SCHOOL_BROCHURE_FILENAME=brosur-spmb-azzahra.jpeg
```

Catatan: pastikan `APP_KEY` terisi di environment production.

## 6. Build & Deploy Commands

Gunakan command berikut di pipeline deploy Laravel Cloud:

Build command:

```bash
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev
npm ci
npm run production
```

Deploy command:

```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan event:cache
php artisan view:cache
php artisan queue:restart || true
```

## 7. Tahap Deploy (Staging Lalu Production)

1. Deploy ke environment staging dulu.
2. Lakukan smoke test halaman publik: Home, Profil, Program, Guru/Staff, Berita, Galeri, Kontak, Pendaftaran.
3. Login admin panel (`/panel`) dan cek CRUD utama.
4. Uji form pendaftaran + upload foto.
5. Uji export pendaftaran `CSV` / `DOCX` + `PDF foto`.
6. Uji kirim email kontak/notification.
7. Uji akses file upload dari browser setelah deploy ulang (validasi object storage benar-benar dipakai).
8. Jika staging aman, promote/deploy ke production.

## 8. Domain & SSL

1. Tambahkan custom domain di Laravel Cloud.
2. Update DNS record sesuai instruksi Laravel Cloud.
3. Tunggu SSL aktif.
4. Verifikasi redirect `http -> https`.
5. Pastikan `APP_URL` sama dengan domain production final.

## 9. Checklist Go-Live

1. `php artisan test` lulus.
2. Migration production sukses.
3. Admin panel bisa login.
4. Upload file bisa tersimpan dan bisa diakses kembali.
5. Export pendaftaran menghasilkan file sesuai format.
6. Kontak/email berjalan.
7. Tidak ada error kritis di log setelah deploy.

## 10. Rollback Plan

1. Simpan release tag git sebelum deploy (`vYYYY.MM.DD`).
2. Jika error produksi, rollback ke deployment sebelumnya dari Laravel Cloud.
3. Jika perlu, rollback migration sesuai prosedur data.
4. Perbaiki di staging, baru deploy ulang.

## 11. Catatan Operasional

1. Setelah go-live, jadwalkan backup database harian.
2. Aktifkan monitoring uptime dan alert error.
3. Gunakan branch protection untuk branch production.
4. Hindari deploy langsung dari lokal tanpa review/CI.
