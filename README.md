# Fresh Consultant

Tema WordPress responsif untuk website pelatihan, sertifikasi, artikel, aktivitas, dan pendaftaran Fresh Consultant.

## Teknologi

- WordPress
- PHP 8+
- JavaScript
- CSS responsif
- Custom Post Types dan taxonomies
- LocalWP untuk pengembangan lokal

## Persyaratan

- WordPress 6.0 atau lebih baru
- PHP 8.0 atau lebih baru
- LocalWP atau server WordPress dengan lingkungan lokal
- Browser modern

## Instalasi lokal

1. Jalankan LocalWP dan buka instalasi `fresh-consultant`.
2. Aktifkan tema dari **Appearance > Themes**.
3. Pastikan folder tema aktif adalah:
   `app/public/wp-content/themes/fresh-consultant`
4. Buka **Settings > Permalinks** dan pilih struktur permalink, lalu simpan sekali.
5. Selesaikan konfigurasi halaman dan menu sebagaimana dijelaskan di bawah.

## Lokasi sumber kode

Folder tema ini adalah satu-satunya source code tema:

`C:\Users\user\Local Sites\fresh-consultant\app\public\wp-content\themes\fresh-consultant`

Jangan mengedit tema hasil duplikasi atau salinan. Perubahan PHP, CSS, JavaScript, dan template dilakukan melalui VS Code pada folder tersebut.

## Penggunaan Dashboard

### Halaman

Kelola Beranda, Tentang Kami, Pelatihan, Artikel, Aktivitas, Kontak, dan Pendaftaran pada **Pages**. Isi konten website melalui editor WordPress, bukan hardcoded PHP.

### Pelatihan

Kelola program pada menu **Pelatihan**. Gunakan field jadwal, durasi, lokasi, harga, kuota, modul, persyaratan, fasilitas, serta unggahan featured image dari editor dan meta box tema.

Taxonomy pelatihan tersedia untuk:

- Sertifikasi
- Kategori
- Metode
- Lokasi

Tambahkan istilah taxonomy sebelum menetapkannya pada pelatihan agar pilihan filter dapat digunakan.

### Artikel dan Aktivitas

Kelola artikel melalui **Posts** dan aktivitas melalui menu **Aktivitas**. Gunakan status *Publish* hanya untuk konten yang siap tampil publik. Gunakan featured image agar kartu dan halaman detail memiliki visual yang konsisten.

### Menu

Buat atau edit menu di **Appearance > Menus**. Tambahkan tautan pada lokasi menu **Primary Menu** untuk header dan **Footer Menu** untuk footer.

### Formulir

Pendaftaran dan pesan kontak disimpan sebagai data WordPress melalui CPT privat/admin-only. Catatan dan data peserta dapat ditinjau pada menu administrasi yang tersedia.

## Struktur folder

- `front-page.php` — halaman Beranda
- `archive-pelatihan.php` — katalog Pelatihan
- `single-pelatihan.php` — detail Pelatihan
- `assets/css/` — stylesheet modular
- `assets/js/` — JavaScript interaksi
- `inc/` — CPT, taxonomy, meta, filter, dan handler form
- `template-parts/` — komponen kartu dan bagian reuse
- `DEVELOPMENT.md` — workflow sinkronisasi LocalWP

## Fitur

- Template hierarki WordPress
- Katalog Pelatihan dengan pencarian, filter, dan pengurutan
- Taxonomy kategori, metode, lokasi, dan sertifikasi
- Form pendaftaran bertahap
- Validasi sisi browser dan server
- Nonce untuk form
- Penyimpanan data ke WordPress
- Navigasi desktop/mobile
- Tab detail Pelatihan
- Notifikasi sukses/gagal
- Transisi animasi dan dukungan `prefers-reduced-motion`
- Layout responsif

## Kontribusi dan penggunaan AI

Saya memakai AI sebagai teman bantu saat mengerjakan proyek ini.

### Bagian yang saya kerjakan

- Memahami kebutuhan tes dan menentukan tujuan website.
- Menjelaskan kondisi proyek WordPress dan LocalWP yang sudah ada.
- Memberi arahan tampilan dan menyampaikan bagian yang menurut saya perlu diperbaiki.
- Menentukan prioritas: audit dulu, jaga data yang ada, lalu perbaiki bagian yang bermasalah.
- Memilih dan menyetujui perubahan yang sesuai dengan kebutuhan proyek.
- Bertanggung jawab memahami hasil akhir dan mengecek website sebelum menyerahkannya.

### Bagian yang dibantu AI

- Membantu membaca dan mengaudit kode yang sudah ada.
- Memberi usulan solusi, lalu membantu menulis atau memperbaiki beberapa bagian kode.
- Membantu membuat dokumentasi dan merapikan penjelasan teknis.
- Membantu menjalankan pemeriksaan teknis serta mencari penyebab masalah.

Jadi, AI membantu mempercepat pekerjaan teknis, tetapi keputusan tentang kebutuhan dan arah proyek tetap dari saya.

## Workflow GitHub

Repository tugas Fresh Consultant:

**https://github.com/fariqnganjuk/Fresh-Consultant**

Sebelum mengirim perubahan, buka terminal VS Code di folder tema ini lalu periksa repository yang sedang aktif:

   ```bash
   git rev-parse --show-toplevel
   git remote -v
   git status --short
   ```

Saat panduan ini ditulis, folder tema masih berada di dalam repository induk `C:\Users\user` yang remote-nya `fariqnganjuk/be-marketplace`. **Jangan push dari repository induk itu.** Kalau `git rev-parse --show-toplevel` tidak menunjukkan folder tema dan remote bukan URL Fresh Consultant di atas, siapkan repository khusus dari terminal yang sedang berada di folder tema:

   ```bash
   git init -b main
   git remote add origin https://github.com/fariqnganjuk/Fresh-Consultant.git
   git rev-parse --show-toplevel
   git remote -v
   ```

Jalankan `git init` hanya jika folder tema belum punya repository Git sendiri. Pastikan root yang tampil adalah folder tema ini dan `origin` menunjuk ke repository Fresh Consultant sebelum melanjutkan. Jika repository GitHub sudah berisi commit atau file, sinkronkan dan periksa riwayatnya terlebih dahulu; jangan menimpa riwayat dengan force push.

**Kalau repository GitHub masih kosong**, unggah dulu seluruh source tema yang sudah diperiksa sebagai commit awal. Jangan hanya mengirim beberapa file karena repository akan belum lengkap:

   ```bash
   git add .
   git diff --cached --name-only
   git diff --cached --check
   git commit -m "Add Fresh Consultant theme"
   git push -u origin main
   ```

Pastikan daftar file tidak berisi database, kredensial, file `wp-config.php`, dump database, file environment, atau data pribadi. Kalau repository sudah punya source tema, jangan membuat commit awal duplikat; lanjutkan dengan branch fitur dan hanya commit perubahan yang memang baru.

Untuk perubahan lanjutan, buat satu branch:

   ```bash
   git switch -c feature/theme-audit-fixes
   ```

Lalu pisahkan perubahan berdasarkan bagian kerja. Sebelum tiap commit, jalankan `git status --short`, stage hanya file terkait, dan cek hasil stage dengan `git diff --cached --name-only` serta `git diff --cached --check`.

**Tahap 1 — taxonomy katalog pelatihan**

   ```bash
   git add functions.php inc/post-types.php
   git diff --cached --name-only
   git diff --cached --check
   git commit -m "Add training catalog taxonomies"
   ```

**Tahap 2 — responsif dan animasi**

   ```bash
   git add assets/css/detail.css assets/css/main.css style.css
   git diff --cached --name-only
   git diff --cached --check
   git commit -m "Improve training detail responsiveness"
   ```

**Tahap 3 — dokumentasi**

   ```bash
   git add README.md
   git diff --cached --name-only
   git diff --cached --check
   git commit -m "Document project and development workflow"
   ```

Kalau ingin mengirim progres setelah tahap pertama, push branch:

   ```bash
   git push -u origin feature/theme-audit-fixes
   ```

Setelah commit tahap berikutnya, kirim pembaruannya ke branch yang sama:

   ```bash
   git push
   ```

Dengan cara ini, GitHub menampilkan progres melalui commit-commit yang jelas. Tidak perlu membuat commit palsu atau mengaku pekerjaan dilakukan pada waktu yang berbeda. Sebelum push, pastikan file yang akan dikirim hanya source code dan dokumentasi tema—jangan sertakan database LocalWP, kredensial, file `wp-config.php`, dump database, file environment, atau data pribadi. Setelah selesai, bagikan repository atau pull request sesuai instruksi HR.

## Sinkronisasi CSS dan JavaScript

- Semua aset lokal dimuat lewat `wp_enqueue_style()` atau `wp_enqueue_script()`.
- Versi aset menggunakan `filemtime()`.
- Setelah mengubah CSS/JS, lakukan hard refresh atau gunakan browser dengan cache kosong.
- `wp_head()` ada pada header dan `wp_footer()` ada pada footer.

## Pengujian lokal

1. Jalankan situs melalui LocalWP.
2. Buka `http://localhost:10010/`.
3. Uji viewport desktop, tablet, dan mobile.
4. Periksa menu, dropdown, pencarian, filter, tab, formulir, dan notifikasi.
5. Gunakan DevTools untuk memeriksa Console dan Network; pastikan tidak ada 404 atau error JavaScript.
