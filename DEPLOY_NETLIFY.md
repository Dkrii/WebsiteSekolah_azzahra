# Deploy Demo Ke Netlify (Static)

Tujuan: menampilkan tampilan website Laravel ke client melalui Netlify sebagai demo visual.

## Catatan penting

- Netlify dipakai sebagai hosting static untuk demo UI.
- Fitur backend Laravel (login admin, simpan form, CMS realtime) tidak berjalan penuh di mode static.

## Langkah kerja

1. Gunakan branch demo:

```bash
git checkout demo-netlify
```

2. Siapkan data demo:

```bash
php artisan migrate:fresh --seed
```

3. Export semua halaman publik menjadi static HTML:

```bash
php artisan demo:export-static
```

Output export: `dist/`

4. Pastikan file Netlify ada di root:

- `netlify.toml`

5. Commit perubahan:

```bash
git add .
git commit -m "Prepare static demo export for Netlify"
git push -u origin demo-netlify
```

6. Deploy di Netlify:

- Add new site -> Import from GitHub
- Pilih repo + branch: `demo-netlify`
- Build command: `echo "Static demo already prepared"`
- Publish directory: `dist`

## Re-export setelah update tampilan

Setiap ada perubahan UI:

```bash
php artisan demo:export-static
git add dist
git commit -m "Update static demo"
git push
```
