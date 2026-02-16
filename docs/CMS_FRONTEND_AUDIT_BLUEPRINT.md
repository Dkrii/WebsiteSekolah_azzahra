# CMS Frontend Audit and Admin Blueprint

Tanggal audit: 13 Februari 2026  
Project: `WebsiteSekolah`

## 1. Sumber yang diaudit

Route dan backend:
- `routes/web.php`
- `app/Http/Controllers/HomeController.php`
- `app/Http/Controllers/ProfilController.php`
- `app/Http/Controllers/ProgramController.php`
- `app/Http/Controllers/GaleriController.php`
- `app/Http/Controllers/BeritaController.php`
- `app/Http/Controllers/RegistrationController.php`
- `app/Http/Controllers/ContactController.php`
- `app/Services/*.php`

View frontend:
- `resources/views/layouts/app.blade.php`
- `resources/views/home.blade.php`
- `resources/views/profil.blade.php`
- `resources/views/program.blade.php`
- `resources/views/ppdb-info.blade.php`
- `resources/views/pendaftaran.blade.php`
- `resources/views/kontak.blade.php`
- `resources/views/galeri.blade.php`
- `resources/views/galeri/show.blade.php`
- `resources/views/berita/index.blade.php`
- `resources/views/berita/show.blade.php`
- `resources/views/legal/privacy.blade.php`
- `resources/views/legal/terms.blade.php`
- `resources/views/partials/prestasi-carousel.blade.php`

Data layer:
- `app/Models/*.php`
- `database/migrations/2026_02_13_000001_create_cms_core_tables.php`

## 2. Daftar halaman dan section yang ada saat ini

### A. Global layout (dipakai semua halaman)

| Area | Kondisi saat ini | Wajib jadi editable di CMS |
|---|---|---|
| Head metadata | `title` per page, belum ada meta per halaman terpusat | `meta_title`, `meta_description`, `canonical_url`, `robots`, `og:title`, `og:description`, `og:image`, `twitter_card`, `favicon` |
| Theme config | Warna Tailwind hardcoded di layout | Theme token: `primary`, `secondary`, `accent`, `background`, `text`, `button`, `border`, optional font family |
| Header branding | Nama sekolah dan logo dari fallback hardcoded + `SchoolProfile` | Nama brand, logo, alt logo, link logo |
| Navbar desktop + mobile | Menu hardcoded route tetap | Menu builder (hierarki dropdown, internal/external, target, icon, urutan, aktif/nonaktif) |
| CTA header | Tombol "Daftar Sekarang" hardcoded | Label tombol, URL, target, style variant, show/hide |
| Footer kolom 1 | Deskripsi sekolah static fallback | Judul, deskripsi, logo, show/hide |
| Footer kolom 2 | Navigasi hardcoded | Pakai menu location `footer_quick_links` |
| Footer kolom 3 | Alamat/telepon/email dari profile | Label, icon, nilai kontak, urutan |
| Footer kolom 4 | Link social (instagram/tiktok/facebook/youtube) hardcoded | CRUD social links + icon + target + active |
| Footer bottom | Copyright dan link legal | Teks copyright dinamis + tautan legal dinamis |
| Floating WhatsApp | URL WA hardcoded dari profile | Enable/disable, nomor, pesan default, posisi, style |
| Icon style mapping | JS semantic icon mapping hardcoded | Mapping icon dan style preset configurable dari admin |

### B. Halaman Home (`/`)

| Section | Kondisi saat ini | Field yang harus editable |
|---|---|---|
| Hero | Judul/subjudul/CTA/avatar/foto hardcoded, carousel prestasi dari DB + fallback hardcoded | Eyebrow, title, highlighted text, subtitle, CTA primary, CTA secondary, trust text, trust avatars, background style, show/hide komponen |
| Hero prestasi carousel | Data `Prestasi` + fallback | Source mode (`dynamic`/`manual`), max items, item fields (`title`,`label`,`meta`,`year`,`image`), autoplay, navigation mode |
| Keunggulan kami | 4 kartu hardcoded | Section title/subtitle, repeatable cards (`icon`,`icon_style`,`title`,`description`,`link optional`), urutan drag-drop |
| Kegiatan terbaru | Judul section static, cards dari `Berita` | Judul/subjudul, jumlah item, source category filter, CTA "Lihat Semua", card fields mapping |
| Testimoni | Full hardcoded (quote + profil) | Repeatable testimonials (`quote`,`name`,`role`,`photo`,`rating`,`is_featured`) + style layout |

### C. Halaman Profil (`/profil`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero profil | Background dan CTA hardcoded, title pakai nama sekolah | Hero background image, title template, subtitle, CTA text/link, overlay strength |
| Timeline perjalanan | Semua item hardcoded | Repeatable timeline (`year`,`title`,`description`,`icon`,`color`,`sort_order`,`is_active`) |
| Visi misi | Isi dari `SchoolProfile`, heading static | Heading/subheading, card label, icon, content rich text (visi/misi), style |
| Tim pengajar | Data `Guru` dinamis, heading static | Section title/subtitle, item count, tampilkan rating yes/no, card variant |
| Prestasi dan sertifikasi | Data `Prestasi` dinamis, heading static | Heading/subtitle, source filter, carousel settings |

### D. Halaman Program (`/program`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero program | Full hardcoded | Badge text, title, subtitle, background image, CTA1/CTA2 |
| Kurikulum tabs | Hardcoded tab dan isi konten | Dynamic tab list, tab content blocks, image, bullet points, CTA |
| Fokus utama | 3 item hardcoded | Repeatable focus items (`title`,`description`,`icon`,`is_checked`,`sort_order`) |
| Jadwal harian | Timeline hardcoded | Repeatable schedule blocks (`time`,`title`,`description`,`icon`,`color`) |
| Agenda mendatang | Item dari `Kegiatan`, heading static | Heading/subheading, source filter, max items, empty state text |
| Kalender akademik | Bulan "Januari 2025" dan marker hardcoded | Academic calendar data (`month`,`year`,`events[]`), navigasi prev/next, event labels |
| Ekskul seru | Data `Ekskul`, heading static | Heading/subheading, item source, max items, card style |

### E. Halaman Info PPDB (`/info-ppdb`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero PPDB | Banyak teks/year/copy hardcoded | Badge status, title, tahun ajaran, subtitle, CTA daftar, CTA brosur, social proof text/avatars, hero image |
| Alur pendaftaran | 4 langkah hardcoded | Repeatable steps (`step_no`,`title`,`description`,`icon`,`style`) |
| Persyaratan dokumen | Item hardcoded | Repeatable document requirements (`name`,`notes`,`icon`,`color`) |
| Bantuan WA | Callout semi hardcoded | Label, content, nomor WA, CTA label |
| Biaya pendidikan | Nominal hardcoded | Fee items repeatable (`label`,`amount`,`notes`), discount banner, CTA |
| Jadwal gelombang | Hardcoded 3 gelombang | Repeatable waves (`name`,`period`,`description`,`is_primary`) |
| FAQ PPDB | Data `Faq` | Heading text, limit items, ordering source |
| Kontak PPDB | Data profile + static copy | Heading/subheading, contact labels, CTA WA |

### F. Halaman Form Pendaftaran (`/pendaftaran`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero form | Background + copy hardcoded | Hero background, title, subtitle |
| Form pendaftaran | Struktur field fixed, label/placeholder static | Form builder schema (group, field label, required, placeholder, validation, hint text, file rules) |
| Alert success/error | Pesan hardcoded | Message template success/error |
| Sidebar kontak | Data profile + copy static | Heading, text, CTA WA label, icon set |
| FAQ ringkas | Data `Faq` | Heading, source, jumlah item |

### G. Halaman Kontak (`/kontak`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero kontak | Background + copy hardcoded | Hero image, title, subtitle |
| Contact cards | Label kartu static, data dari profile | Card title/icon/label per channel (telepon/WA/email) |
| Form kontak | Label/placeholder static | Form schema dan validasi, auto responder template |
| Alamat dan jam operasional | Data profile + heading static | Heading, icon, format jam operasional, content blocks |
| Quick action | CTA WA dan pendaftaran | Label/link/target/style |
| Map embed | URL iframe hardcoded | Maps URL embed, fallback image, heading |

### H. Halaman Galeri list (`/galeri`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero galeri | Hardcoded | Hero title, subtitle, background |
| Filter kategori | Kategori ditarik dari album + label "Semua" static | Label filter, source category, sort order category |
| Grid album | Data `GaleriAlbum` | Card mapping (`cover`,`title`,`photo_count`,`badge`,`slug`) |
| Video highlight | Mengambil 2 album pertama | Rule source highlight (manual select/auto latest), judul/subjudul, play icon style |
| Summary footer | Text total album | Label template dan toggle |

### I. Halaman Galeri detail (`/galeri/{slug}`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Breadcrumb/back | Label hardcoded | Label breadcrumb/back, icon |
| Header album | Data album + label default | Heading format, meta labels (`kategori`,`tanggal`,`jumlah foto`) |
| Grid foto | Data `GaleriPhoto` | Captions, alt text, urutan, lightbox toggle, lazy load |
| Empty state | Hardcoded | Judul, deskripsi, icon |

### J. Halaman Berita list (`/berita`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Hero berita | Hardcoded | Badge, title, subtitle, background effects |
| Search + category filter | Placeholder hardcoded, kategori hardcoded 3 jenis | Placeholder, filter list dynamic dari kategori DB, style |
| Grid artikel | Data `Berita` | Card fields, excerpt length, badge color mapping by category |
| Pagination | Laravel default links | Pagination style/config per page |
| Sidebar social | Card static + link sebagian dari profile | Items social dinamis (icon, label, URL) |
| Sidebar artikel populer | Data `popular` | Heading, source rule (views, latest, manual pin), max items |
| Sidebar card PPDB | Full hardcoded | Background image, title, subtitle, CTA text/link |

### K. Halaman Berita detail (`/berita/{slug}`)

| Section | Kondisi saat ini | Field editable |
|---|---|---|
| Breadcrumb | Label hardcoded | Breadcrumb labels & separator |
| Header artikel | Category badge + title + date, author hardcoded "Admin Sekolah" | Badge mapping, author mode (manual/from user), date format |
| Featured image | Dari article thumbnail | Image, caption optional, alt text |
| Konten artikel | Rich text dari DB | WYSIWYG blocks, embed, quote, gallery in article |
| Share buttons | Link social static set | Platform enable/disable, share template, icon |
| Related articles | Source popular | Source mode (related category/manual/latest), item count, heading |
| CTA akhir | Tombol "Lihat Semua Berita" | Label/link/style |

### L. Halaman legal

| Halaman | Kondisi saat ini | Field editable |
|---|---|---|
| `/kebijakan-privasi` | Full static hardcoded | Title, rich text content, SEO |
| `/syarat-ketentuan` | Full static hardcoded | Title, rich text content, SEO |

## 3. Gap saat ini vs target CMS modular

Status sekarang:
- Sudah ada CRUD konten data utama via Filament untuk: `Berita`, `GaleriAlbum`, `Guru`, `Kegiatan`, `Prestasi`, `SchoolProfile`, `Pendaftaran`.
- Belum ada module admin untuk: `FAQ`, `Menu Builder`, `Footer Builder`, `Pages Builder`, `Section Builder`, `Theme Settings`, `SEO Manager`, `Media Manager` terpusat, `User Role UI`, `Audit Log UI`.
- Struktur tabel CMS core sudah dibuat (`pages`, `page_sections`, `section_items`, `settings`, `menus`, dll), tetapi model, service, resource, dan renderer frontend untuk tabel CMS core belum terimplementasi.
- Banyak konten frontend masih hardcoded di Blade.

## 4. Rancangan struktur database fleksibel

Catatan: mengikuti tabel wajib dari requirement dan menyesuaikan dengan tabel CMS core yang sudah ada.

### 4.1 Core CMS

| Tabel | Kolom inti | Fungsi |
|---|---|---|
| `roles` | `name`, `label`, `permissions(json)` | Role dan permission |
| `users` | + `role_id` | User admin/editor |
| `pages` | `name`,`slug`,`status`,`template`,`seo(json)`,`theme(json)`,`settings(json)`,`preview_token` | Entitas halaman |
| `page_sections` | `page_id`,`name`,`key`,`type`,`component`,`sort_order`,`is_active`,`layout(json)`,`style(json)`,`settings(json)` | Struktur section per halaman |
| `section_items` | `page_section_id`,`name`,`item_type`,`sort_order`,`is_active`,`content(json)`,`settings(json)` | Elemen repeatable pada section |
| `settings` | `group`,`key`,`type`,`value(json)`,`is_public` | Global settings |
| `media_files` | `disk`,`path`,`mime_type`,`size`,`alt_text`,`folder`,`meta(json)` | Library media terpusat |
| `menus` | `name`,`location`,`is_active` | Konfigurasi menu (header/footer) |
| `menu_items` | `menu_id`,`parent_id`,`label`,`url`,`route_name`,`target`,`icon`,`sort_order`,`is_active`,`settings(json)` | Item menu + dropdown |
| `content_versions` | `versionable_type`,`versionable_id`,`payload(json)`,`notes`,`created_by` | Versioning dan rollback |
| `logs` | `user_id`,`event`,`auditable_type`,`auditable_id`,`old_values`,`new_values`,`ip_address` | Audit log |

### 4.2 Content module

| Tabel | Kolom inti | Fungsi |
|---|---|---|
| `posts` | `category_id`,`title`,`slug`,`excerpt`,`content`,`cover_image`,`status`,`published_at`,`seo(json)` | Blog/artikel |
| `categories` | `name`,`slug`,`description`,`is_active` | Kategori post |
| `tags` | `name`,`slug` | Tag post |
| `post_tag` | `post_id`,`tag_id` | Pivot tag |
| `galleries` | `title`,`slug`,`description`,`cover_image`,`status`,`published_at`,`settings(json)` | Album galeri |
| `gallery_items` | `gallery_id`,`media_file_id`,`caption`,`alt_text`,`sort_order`,`is_active` | Item foto/video album |
| `staff` | `name`,`slug`,`position`,`bio`,`photo`,`socials(json)`,`sort_order`,`is_active` | Guru/staff |

### 4.3 Tabel tambahan yang disarankan

| Tabel | Kolom inti | Alasan |
|---|---|---|
| `section_templates` | `name`,`key`,`schema(json)`,`preview_image`,`is_active` | Reusable section template |
| `page_routes` | `page_id`,`path`,`type(static/dynamic)` | Mendukung custom page dan multi-path |
| `redirects` | `from_path`,`to_path`,`status_code`,`is_active` | SEO redirect management |
| `seo_sitemaps` (opsional) | `type`,`payload`,`generated_at` | Cache sitemap otomatis |

### 4.4 Standar JSON section (`section_items.content`)

Contoh format fleksibel:

```json
{
  "title": "Belajar Seru, Tumbuh Bahagia",
  "subtitle": "Membangun karakter anak...",
  "description": "....",
  "image": {
    "media_id": 12,
    "url": "/storage/hero.jpg",
    "alt": "Anak belajar"
  },
  "button": {
    "label": "Daftar Sekarang",
    "url": "/pendaftaran",
    "target": "_self",
    "variant": "primary"
  },
  "icon": {
    "library": "material",
    "name": "school",
    "color": "#1f2556",
    "size": 24
  }
}
```

## 5. Rancangan menu admin dan fitur CRUD

### 5.1 Struktur menu admin

| Menu | Submenu | Fitur |
|---|---|---|
| Dashboard | Ringkasan | Statistik konten, quick action, recent activity |
| Pages Manager | List Pages, Create Page, Edit Page, Page SEO | CRUD halaman, status draft/publish, preview |
| Section Builder | Per page section canvas | Add section dari template, drag-drop urutan, hide/show, duplicate, inline edit |
| Menu and Navigation | Header, Footer menus | CRUD menu, nested dropdown, external link, open in new tab |
| Footer Manager | Footer content blocks | Edit kontak/footer links/social/copyright |
| Media Manager | Library, Folder, Unused Media | Upload drag-drop, foldering, search, replace, compress, delete unused |
| Blog/Artikel | Posts, Categories, Tags | CRUD post, WYSIWYG, cover, publish schedule |
| Galeri | Albums, Items | CRUD album, multi-upload, caption, sort |
| Staff/Guru | Staff list | CRUD staff/guru, foto, jabatan, bio, social |
| Program/Kegiatan | Programs, Events | CRUD program/event cards, agenda |
| FAQ | FAQ list | CRUD FAQ, sort order, active flag |
| Forms | Pendaftaran, Kontak messages | Form submissions, status workflow, export |
| Global Settings | School identity, Theme, Contact, Integrations | Nama sekolah, logo, favicon, jam operasional, social links, maps, colors |
| SEO | Metadata, Sitemap, Redirects | Meta per halaman, OG image, robots, auto sitemap |
| Users and Roles | Users, Roles, Activity log | CRUD user, role permission, reset password, audit trail |

### 5.2 Fitur wajib lintas modul

| Fitur | Implementasi minimum |
|---|---|
| Draft + Publish | `status` + `published_at` |
| Preview mode | `preview_token` di `pages` |
| Autosave | Simpan berkala setiap perubahan form builder |
| Versioning rollback | Simpan ke `content_versions`, tampilkan 5 versi terakhir |
| Drag and drop | Reorder `page_sections.sort_order` dan `section_items.sort_order` |
| Audit log | Simpan event CRUD ke tabel `logs` |
| Sanitasi HTML | Whitelist tag saat save rich text |

## 6. Rancangan API endpoint (jika backend terpisah)

Prefix contoh: `/api/v1`

### 6.1 Auth dan user

| Method | Endpoint | Fungsi |
|---|---|---|
| `POST` | `/auth/login` | Login admin |
| `POST` | `/auth/logout` | Logout |
| `GET` | `/auth/me` | Profile login user |
| `GET` | `/admin/users` | List users |
| `POST` | `/admin/users` | Create user |
| `PATCH` | `/admin/users/{id}` | Update user |
| `POST` | `/admin/users/{id}/reset-password` | Reset password |

### 6.2 Pages dan sections

| Method | Endpoint | Fungsi |
|---|---|---|
| `GET` | `/admin/pages` | List pages + filter status |
| `POST` | `/admin/pages` | Create page |
| `GET` | `/admin/pages/{id}` | Detail page + sections |
| `PATCH` | `/admin/pages/{id}` | Update page info/seo/theme |
| `POST` | `/admin/pages/{id}/publish` | Publish page |
| `POST` | `/admin/pages/{id}/unpublish` | Unpublish page |
| `GET` | `/admin/pages/{id}/preview` | Generate/ambil preview url |
| `POST` | `/admin/pages/{id}/sections` | Add section |
| `PATCH` | `/admin/sections/{id}` | Update section |
| `DELETE` | `/admin/sections/{id}` | Delete section |
| `POST` | `/admin/pages/{id}/sections/reorder` | Reorder section drag-drop |
| `POST` | `/admin/sections/{id}/items` | Add section item |
| `PATCH` | `/admin/section-items/{id}` | Update item content/settings |
| `DELETE` | `/admin/section-items/{id}` | Delete item |
| `POST` | `/admin/sections/{id}/items/reorder` | Reorder item |

### 6.3 Menu, footer, settings

| Method | Endpoint | Fungsi |
|---|---|---|
| `GET` | `/admin/menus` | List menu |
| `POST` | `/admin/menus` | Create menu |
| `PATCH` | `/admin/menus/{id}` | Update menu |
| `POST` | `/admin/menus/{id}/items` | Add menu item |
| `PATCH` | `/admin/menu-items/{id}` | Update item |
| `POST` | `/admin/menus/{id}/items/reorder` | Reorder menu |
| `GET` | `/admin/settings` | List settings by group |
| `PATCH` | `/admin/settings/bulk` | Bulk update settings |

### 6.4 Media

| Method | Endpoint | Fungsi |
|---|---|---|
| `GET` | `/admin/media` | List/search media |
| `POST` | `/admin/media/upload` | Upload file |
| `PATCH` | `/admin/media/{id}` | Update alt/caption/folder |
| `DELETE` | `/admin/media/{id}` | Delete media |
| `GET` | `/admin/media/unused` | Deteksi file tidak terpakai |

### 6.5 Blog, gallery, staff, FAQ

| Method | Endpoint | Fungsi |
|---|---|---|
| `GET/POST` | `/admin/posts` | CRUD post |
| `GET/PATCH/DELETE` | `/admin/posts/{id}` | Detail/update/delete post |
| `GET/POST` | `/admin/categories` | CRUD category |
| `GET/POST` | `/admin/tags` | CRUD tags |
| `GET/POST` | `/admin/galleries` | CRUD album |
| `POST` | `/admin/galleries/{id}/items` | Add gallery items (multi upload) |
| `GET/POST` | `/admin/staff` | CRUD staff/guru |
| `GET/POST` | `/admin/faqs` | CRUD FAQ |

### 6.6 Versioning, logs, preview public API

| Method | Endpoint | Fungsi |
|---|---|---|
| `GET` | `/admin/versions/{type}/{id}` | List versi konten |
| `POST` | `/admin/versions/{versionId}/rollback` | Rollback ke versi tertentu |
| `GET` | `/admin/logs` | Audit activity log |
| `GET` | `/public/pages/{slug}` | Render data page published |
| `GET` | `/public/menus/{location}` | Public menu |
| `GET` | `/public/settings` | Public settings (branding/theme/contact) |
| `GET` | `/public/posts` | Listing post published |
| `GET` | `/public/posts/{slug}` | Detail post published |
| `GET` | `/public/sitemap.xml` | Sitemap otomatis |

## 7. Mapping implementasi bertahap

Prioritas 1:
- Jadikan `layouts/app.blade.php` full dynamic: branding, menu, footer, social, floating WA, theme token.
- Buat module `Pages + Section Builder` dan renderer frontend dari `pages/page_sections/section_items`.
- Terapkan SEO per halaman dan preview draft.

Prioritas 2:
- Migrasi section statis pada `home`, `profil`, `program`, `ppdb-info`, `kontak` menjadi section JSON.
- Integrasi Media Manager dan alt text.
- Tambah FAQ resource dan manager.

Prioritas 3:
- Versioning UI + rollback, audit log UI.
- Reusable section template.
- Sitemap generator + redirect manager.

## 8. Kesimpulan audit

Semua halaman inti sudah teridentifikasi dan bisa dimodularisasi berbasis `Page -> Sections -> Section Items -> Settings`.

Agar requirement "tanpa edit kode untuk semua konten" benar-benar terpenuhi, fokus utama implementasi adalah:
- menghapus hardcoded content dari Blade,
- menjadikan header/footer/theme/menu sebagai konfigurasi admin,
- menjadikan setiap section halaman sebagai entity CMS yang bisa diatur urutan, visibilitas, dan isinya dari panel admin.

