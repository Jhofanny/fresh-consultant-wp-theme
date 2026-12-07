# Fresh Consultant — Tema WordPress

Tema WordPress untuk **PT Fresh Galang Mandiri (Fresh Consultant)**, perusahaan
pelatihan dan sertifikasi K3 di Yogyakarta. Dibangun dari tiga halaman desain
(daftar pelatihan, detail pelatihan, pendaftaran) dengan fungsi yang benar-benar
jalan: cari, filter, pagination, tab/accordion, dan dua form pendaftaran.

- **Versi:** 1.0.0
- **Membutuhkan:** WordPress 6.0+, PHP 8.0+
- **Slug tema:** `fresh-consultant`

## Fitur

- **Beranda / daftar pelatihan** (`front-page.php`) — hero, form cari (GET),
  filter Kategori / Metode / Sertifikasi / Lokasi / Urutkan, dua seksi
  (Sertifikasi & Non Sertifikasi) dengan pagination independen
  (`pg_sert` / `pg_non`), state kosong bila tidak ada hasil.
- **Detail pelatihan** (`single-pelatihan.php`) — badge KEMNAKER, meta tanggal /
  metode / lokasi, tab Overview–Kurikulum–Persyaratan–Fasilitas–Training
  Method–Jadwal, accordion modul (dengan JP), tabel jadwal, 3 pelatihan
  terkait, form sidebar (AJAX + fallback POST biasa).
- **Pendaftaran 3 langkah** (`page-pendaftaran.php`, template "Pendaftaran
  Pelatihan") — progress 3 segmen, validasi tiap langkah, ringkasan sebelum
  submit, notifikasi sukses/gagal.
- **Data** — CPT `pelatihan` + taksonomi `kategori_pelatihan`, `metode`,
  `lokasi`, `sertifikasi`; CPT privat `pendaftaran` untuk menyimpan semua
  submission (terlihat di wp-admin, tidak punya halaman publik).
- **Keamanan** — semua `$_GET`/`$_POST` disanitasi, semua output di-escape
  (`esc_html`/`esc_attr`/`esc_url`), nonce di semua form, validasi server-side
  (wajib isi, format email, nomor HP min. 8 digit).
- **Responsif** — 1280px dan 390px tanpa overflow horizontal; konten tetap
  terlihat walau JavaScript mati (animasi reveal hanya geser, tidak pernah
  menyembunyikan konten).

## Struktur

```
fresh-consultant/
├── style.css                 # token brand + semua gaya (termasuk responsif)
├── functions.php             # setup, enqueue, CPT, taksonomi, helper listing
├── header.php / footer.php   # header (gelap di beranda, terang di halaman lain) + footer navy
├── index.php                 # fallback loop
├── front-page.php            # halaman daftar pelatihan
├── archive-pelatihan.php     # arsip semua pelatihan
├── single-pelatihan.php      # halaman detail pelatihan
├── page-pendaftaran.php      # template halaman pendaftaran 3 langkah
├── inc/form-handler.php      # handler admin-post.php (nonce + sanitasi + simpan)
├── js/main.js                # tab, accordion, form AJAX, form 3 langkah, reveal
├── template-parts/
│   ├── card-pelatihan.php    # kartu horizontal pelatihan
│   ├── filter-form.php       # form cari + 5 filter (GET)
│   └── pagination.php        # pagination satu seksi (param mandiri)
├── assets/img/               # logo + foto (crop dari screenshot desain, tanpa hotlink)
└── screenshot.png            # tangkapan layar tema (1200×900)
```

## Cara install

### 1. Pasang tema

Salin folder tema ke `wp-content/themes/fresh-consultant/`, lalu aktifkan dari
**Appearance → Themes**, atau via wp-cli:

```bash
wp theme activate fresh-consultant
```

### 2. Isi data contoh (opsional, untuk situs tes)

```bash
bash scripts/seed.sh
```

Script ini (dijalankan di server, di folder `arena-test`) membuat taksonomi,
30 pelatihan (termasuk pelatihan unggulan TKBT dengan modul/persyaratan/
fasilitas/jadwal sesuai desain), mengunggah foto sebagai featured image
bergiliran, membuat halaman Beranda + Pendaftaran, mengatur front page,
permalink `/%postname%/`, dan menu utama. Script ini idempotent — pelatihan
lama dihapus dulu lalu dibuat ulang.

### 3. Pengaturan halaman (bila tidak memakai seed)

- **Settings → Reading:** "Your homepage displays" → *A static page*,
  Homepage: **Beranda**, Posts page: halaman apa pun (mis. Sample Page).
- **Pages → Pendaftaran:** ubah template menjadi **Pendaftaran Pelatihan**.
- **Appearance → Menus:** buat menu, isi Beranda, Pelatihan (dengan submenu
  Sertifikasi / Non Sertifikasi), Pendaftaran, Tentang Kami, Artikel,
  Aktivitas, Kontak; tetapkan ke lokasi **Menu Utama**.

## Catatan / keterbatasan

- Menu **Tentang Kami, Artikel, Aktivitas** masih tautan `#` karena halaman
  tersebut belum ada — ganti dengan halaman asli bila sudah dibuat.
- Logo **ALPK3 Indonesia** dan **ISO** di footer diganti badge teks, karena
  aset logonya tidak tersedia dari screenshot desain.
- Foto hero beranda memakai foto panel pendaftaran (crop dari desain), karena
  foto hero asli tidak bisa dipakai (ada teks nav/headline menempel).
- Foto kartu digilir di antara tiga foto crop yang tersedia.

## Tentang pembuatan tema ini (penjelasan AI)

Tema ini dibuat dengan bantuan AI (Muse) berdasarkan design doc dan
implementation plan yang ditulis terpisah, lalu diuji di situs WordPress tes
(Playwright: cari/filter/pagination, tab/accordion, kedua form, screenshot
desktop 1280px + mobile 390px, dan cek tanpa JavaScript). Semua fungsi diuji
langsung di browser sebelum diserahkan — bukan sekadar "kode selesai".

**Yang saya perbaiki sendiri:**
- Melakukan review visual dan menemukan bug ikon pencarian yang posisinya turun di HP, dari screenshot saya — lalu mengarahkan perbaikannya (perbaikan kodenya di commit `588215c`).
- Memimpin pengujian akhir: menegaskan pemeriksaan HP harus tuntas dan meminta audit teliti sebelum submit — dari situ lahir audit 3, pemeriksaan 30 halaman detail, instalasi baru dari repo, dan Lighthouse.
- Melakukan acceptance review di HP dan PC sebelum submit, dan memberi persetujuan push ke GitHub setelah semuanya bersih.
- Menyiapkan repository GitHub dan akses deployment (Deploy Key), agar tema bisa di-push dengan riwayat commit yang utuh.
- Menyiapkan dan menyediakan seluruh bahan desain — tiga screenshot — yang menjadi satu-satunya acuan pengerjaan tema.
- Menetapkan kebijakan keterbukaan AI: bantuan AI ditulis jujur dan terbuka di README, sesuai aturan rekrutmen, bukan disembunyikan.
