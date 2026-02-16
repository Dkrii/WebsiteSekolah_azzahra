# Checklist Data Dummy Untuk Persiapan Go-Live

Dokumen ini berisi data yang perlu disiapkan client sebelum aplikasi dipakai produksi.  
Semua data di bawah bisa diisi dummy dulu, lalu diganti data asli.

## 1) Profil Sekolah
| Field | Fungsi | Format |
|---|---|---|
| `name` | Nama resmi sekolah (ditampilkan di header/footer). | `string` |
| `logo_url` | Logo sekolah untuk branding. | `string` (URL/path file) |
| `description` | Deskripsi singkat sekolah. | `text` |
| `vision` | Visi sekolah. | `text` |
| `mission` | Misi sekolah. | `text` |
| `address` | Alamat lengkap sekolah. | `text` |
| `phone` | Nomor telepon utama sekolah. | `string` |
| `whatsapp` | Nomor WhatsApp resmi sekolah. | `string` |
| `email` | Email resmi sekolah. | `string` (email) |
| `operating_hours` | Jam operasional per hari. | `json/object` |

## 2) Berita & Kegiatan (Artikel)
| Field | Fungsi | Format |
|---|---|---|
| `title` | Judul artikel. | `string` |
| `slug` | URL artikel (boleh auto-generate). | `string` |
| `content` | Isi artikel lengkap. | `text/html` |
| `thumbnail_url` | Gambar utama artikel. | `string` (URL/path file) |
| `category` | Kategori artikel (`pengumuman/kegiatan/prestasi/edukasi/event`). | `string` |
| `published_at` | Tanggal publikasi. | `date` |
| `is_featured` | Tandai artikel unggulan. | `boolean` |
| `is_active` | Status tampil/tidak. | `boolean` |

## 3) Album Galeri
| Field | Fungsi | Format |
|---|---|---|
| `title` | Judul album. | `string` |
| `slug` | URL album (boleh auto-generate). | `string` |
| `description` | Deskripsi album/kegiatan. | `text` |
| `cover_url` | Sampul album. | `string` (URL/path file) |
| `category` | Kategori album (mis. Pentas Seni, Outing, Wisuda). | `string` |
| `event_date` | Tanggal kegiatan. | `date` |
| `is_active` | Status tampil album. | `boolean` |

## 4) Foto Dalam Album
| Field | Fungsi | Format |
|---|---|---|
| `album_id` | Relasi ke album galeri. | `number` |
| `photo_url` | File foto kegiatan. | `string` (URL/path file) |
| `caption` | Keterangan foto. | `string` |
| `sort_order` | Urutan tampil foto. | `number` |

## 4B) Video Dalam Album
| Field | Fungsi | Format |
|---|---|---|
| `album_id` | Relasi ke album galeri. | `number` |
| `video_url` | Link video (YouTube/Vimeo/TikTok/dll). | `string` (URL) |
| `title` | Judul singkat video (opsional). | `string` |
| `sort_order` | Urutan tampil video. | `number` |
| `is_active` | Status tampil video di publik. | `boolean` |

## 5) Agenda Program
| Field | Fungsi | Format |
|---|---|---|
| `title` | Nama agenda/program. | `string` |
| `description` | Penjelasan agenda. | `text/html` |
| `event_date` | Tanggal pelaksanaan. | `date` |
| `location` | Lokasi kegiatan. | `string` |
| `photo_url` | Foto agenda. | `string` (URL/path file) |

## 6) Guru & Staf
| Field | Fungsi | Format |
|---|---|---|
| `name` | Nama guru/staf. | `string` |
| `position` | Jabatan/posisi. | `string` |
| `photo_url` | Foto profil guru/staf. | `string` (URL/path file) |
| `bio` | Deskripsi singkat profil. | `text` |
| `sort_order` | Urutan tampil. | `number` |
| `is_active` | Status tampil. | `boolean` |

## 7) Prestasi
| Field | Fungsi | Format |
|---|---|---|
| `title` | Judul prestasi. | `string` |
| `description` | Detail prestasi. | `text/html` |
| `year` | Tahun prestasi. | `number` |
| `photo_url` | Foto pendukung prestasi. | `string` (URL/path file) |

## 8) Ekskul
| Field | Fungsi | Format |
|---|---|---|
| `name` | Nama kegiatan ekskul. | `string` |
| `description` | Deskripsi ekskul. | `text/html` |
| `photo_url` | Foto ekskul. | `string` (URL/path file) |
| `schedule` | Jadwal ekskul. | `string` |
| `is_active` | Status tampil. | `boolean` |

## 9) FAQ PPDB
| Field | Fungsi | Format |
|---|---|---|
| `question` | Pertanyaan yang sering ditanyakan. | `string` |
| `answer` | Jawaban FAQ. | `text/html` |
| `sort_order` | Urutan FAQ. | `number` |
| `is_active` | Status tampil FAQ. | `boolean` |

## 10) Biaya Pendidikan
| Field | Fungsi | Format |
|---|---|---|
| `academic_year` | Tahun ajaran (contoh `2026/2027`). | `string` |
| `registration_fee` | Uang pendaftaran. | `number` |
| `entrance_fee` | Uang pangkal. | `number` |
| `monthly_fee` | SPP bulanan. | `number` |
| `discount_note` | Catatan promo/diskon. | `string` |
| `installment_note` | Catatan ketentuan cicilan. | `string` |
| `sort_order` | Urutan tampil data biaya. | `number` |
| `is_active` | Biaya aktif untuk frontend. | `boolean` |

## 11) Data Pendaftaran Siswa
### A. Data Anak
| Field | Fungsi | Format |
|---|---|---|
| `child_name` | Nama lengkap calon siswa. | `string` |
| `birth_place` | Tempat lahir. | `string` |
| `birth_date` | Tanggal lahir. | `date` |
| `gender` | Jenis kelamin (`L`/`P`). | `string` |
| `address` | Alamat calon siswa. | `text` |
| `photo_url` | Foto anak (opsional). | `string` (URL/path file) |
| `academic_year` | Tahun ajaran pendaftaran. | `string` |
| `status` | Status seleksi (`pending/reviewed/accepted/rejected`). | `string` |

### B. Data Orang Tua/Wali
| Field | Fungsi | Format |
|---|---|---|
| `father_name` | Nama ayah. | `string` |
| `mother_name` | Nama ibu. | `string` |
| `phone` | Nomor utama yang bisa dihubungi. | `string` |
| `father_phone` | Nomor ayah (opsional). | `string` |
| `mother_phone` | Nomor ibu (opsional). | `string` |
| `email` | Email orang tua/wali. | `string` (email) |
| `address` | Alamat orang tua/wali. | `text` |

## 12) Pesan Kontak (dari Form Kontak)
| Field | Fungsi | Format |
|---|---|---|
| `name` | Nama pengirim pesan. | `string` |
| `email` | Email pengirim. | `string` (email) |
| `phone` | Nomor telepon pengirim. | `string` |
| `subject` | Subjek pesan. | `string` |
| `message` | Isi pesan. | `text` |
| `is_read` | Status sudah dibaca admin atau belum. | `boolean` |

## 13) Akun Admin & Hak Akses
| Field | Fungsi | Format |
|---|---|---|
| `name` | Nama admin. | `string` |
| `email` | Email login admin. | `string` (email) |
| `password` | Password login. | `string` |
| `role` / `role_id` | Peran user (`super_admin/admin/editor`). | `string/number` |
| `permissions` | Daftar izin tiap role. | `array/json` |

---

## Contoh Format Nilai
- `string`: `"TK AZ-ZAHRA"`
- `number`: `450000`
- `date`: `"2026-07-15"`
- `boolean`: `true` / `false`
- `json/object`:
```json
{
  "Senin-Jumat": "07:30-15:00",
  "Sabtu": "08:00-12:00"
}
```

## Catatan Untuk Client
- Prioritaskan menyiapkan **gambar asli** dengan rasio konsisten (disarankan `4:3` atau `16:9`).
- Pastikan semua nomor telepon memakai format nasional/internasional yang konsisten.
- Siapkan konten teks final (visi, misi, deskripsi, FAQ, biaya) sebelum go-live.
