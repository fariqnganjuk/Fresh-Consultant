# Fresh Consultant

### Website Pelatihan dan Sertifikasi

Fresh Consultant adalah tema WordPress untuk website penyedia layanan pelatihan dan sertifikasi. Proyek ini dibuat sebagai bagian dari tes teknis Fullstack Website Developer di PT Arena Wisata Mandiri.

Fokus proyek ini adalah menyajikan informasi program dengan rapi, memudahkan pengunjung mencari pelatihan, dan mengelola konten melalui Dashboard WordPress. Website menggunakan konten WordPress yang tersedia; data pendaftaran atau konten website tidak disimpan sebagai mock data di dalam tema.

## Gambaran Proyek

Tema ini menyediakan halaman beranda, katalog dan detail pelatihan, artikel, aktivitas, kontak, serta pendaftaran. PHP mengatur template dan integrasi WordPress; CSS dan JavaScript menangani tampilan responsif dan interaksi halaman.

Desain dikembangkan dengan mengacu pada materi desain yang diberikan untuk tes. Kesesuaian visual akhir tetap perlu dibandingkan kembali dengan semua halaman desain referensi.

## Fitur Website

- **Katalog Pelatihan** — menampilkan program yang dipublikasikan di WordPress.
- **Detail Pelatihan** — menampilkan informasi program, jadwal, biaya, dan tab detail.
- **Pencarian, filter, dan pengurutan** — membantu pengunjung menyaring katalog. Istilah kategori, metode, dan lokasi perlu dikelola di Dashboard agar menjadi pilihan filter.
- **Pendaftaran** — menyediakan formulir bertahap dan formulir pendaftaran cepat.
- **Artikel dan Aktivitas** — menampilkan konten yang dikelola melalui Dashboard.
- **Navigasi dinamis** — menu header dan footer dapat diatur melalui Dashboard.
- **Validasi formulir** — tersedia validasi di browser dan server serta feedback untuk input yang tidak valid.
- **Responsif** — layout menyesuaikan ukuran layar; tab detail dapat digulir mendatar pada layar kecil.
- **Animasi ringan** — transisi dan animasi menghormati pengaturan `prefers-reduced-motion`.

Hero Beranda memakai gambar tim sebagai elemen visual. Hero katalog memakai foto area kerja, halaman Aktivitas dan detail Pelatihan memakai foto petugas K3, artikel dan pendaftaran memakai foto belajar, sedangkan Tentang dan Kontak memakai foto rapat. Lapisan warna membantu menjaga teks tetap terbaca. Featured image program tetap ditampilkan di halaman detail.

## Teknologi

| Teknologi | Penggunaan |
|---|---|
| WordPress | CMS dan pengelolaan konten |
| PHP | Template tema dan integrasi WordPress |
| HTML5 | Struktur halaman |
| CSS3 | Tampilan dan layout responsif |
| JavaScript | Interaksi menu, filter, tab, dan formulir |
| MySQL atau MariaDB | Penyimpanan data WordPress |
| Git dan GitHub | Pengelolaan versi kode |
| LocalWP | Lingkungan pengembangan lokal |

## Persyaratan Sistem

- WordPress 6.0 atau lebih baru.
- PHP 8.0 atau lebih baru.
- MySQL atau MariaDB yang mendukung instalasi WordPress.
- LocalWP atau lingkungan server WordPress.
- Browser modern.

## Instalasi

### Menggunakan LocalWP yang sudah ada

1. Jalankan situs Fresh Consultant di LocalWP.
2. Buka folder tema yang menjadi source code:

   ```text
   app/public/wp-content/themes/fresh-consultant/
   ```

3. Buka folder tersebut di VS Code. Edit tema di folder ini agar perubahan dibaca instalasi WordPress yang sedang berjalan. Jangan membuat salinan tema kedua untuk diedit.
4. Buka situs lokal: `http://localhost:10010/`.
5. Untuk Dashboard, buka `http://localhost:10010/wp-admin/`.

### Memasang di instalasi WordPress baru

Clone repository ke dalam folder `wp-content/themes/` instalasi WordPress:

```bash
git clone https://github.com/fariqnganjuk/Fresh-Consultant.git fresh-consultant
```

Setelah itu:

1. Masuk ke Dashboard WordPress.
2. Buka **Appearance → Themes**, lalu aktifkan **Fresh Consultant**.
3. Buka **Settings → Permalinks**, pilih **Post name**, lalu simpan.
4. Tetapkan halaman Beranda dan buat menu di Dashboard sesuai kebutuhan situs.

## Mengelola Konten

- **Halaman** seperti Beranda, Tentang Kami, dan Kontak dikelola dari menu **Pages**.
- **Artikel** dikelola dari menu **Posts**.
- **Pelatihan** dikelola dari menu **Pelatihan**. Isi informasi program melalui editor dan field tema, lalu tetapkan taxonomy yang sesuai.
- **Kategori, metode, lokasi, dan status sertifikasi** dikelola pada bagian taxonomy Pelatihan. Tambahkan istilah yang benar sebelum menggunakannya sebagai filter.
- **Aktivitas** dikelola dari menu **Aktivitas**.
- **Menu website** diatur melalui **Appearance → Menus**, lalu hubungkan dengan lokasi Primary Menu atau Footer Menu.
- Form pendaftaran dan pesan kontak ditangani oleh tema dan disimpan sebagai data WordPress privat.

Terbitkan konten hanya jika sudah siap tampil untuk pengunjung. Gunakan gambar unggulan yang sesuai untuk menghindari tampilan placeholder.

## Struktur Folder

```text
fresh-consultant/
├── assets/
│   ├── css/
│   │   ├── detail.css
│   │   ├── listing.css
│   │   ├── main.css
│   │   └── registration.css
│   ├── images/
│   │   ├── hero-learning.webp
│   │   ├── hero-meeting.webp
│   │   ├── hero-safety.jpg
│   │   ├── hero-team.png
│   │   └── hero-warehouse.webp
│   └── js/
│       ├── detail.js
│       ├── listing.js
│       ├── main.js
│       └── registration.js
├── inc/
│   ├── archive-filters.php
│   ├── contact-handler.php
│   ├── helpers.php
│   ├── meta-boxes.php
│   ├── post-types.php
│   └── registration-handler.php
├── template-parts/
│   └── card-pelatihan.php
├── archive-pelatihan.php
├── front-page.php
├── functions.php
├── header.php
├── footer.php
├── index.php
├── page-*.php
├── single-pelatihan.php
├── style.css
├── DEVELOPMENT.md
└── README.md
```

## Pengujian

Berikut status berdasarkan pengujian yang sudah dilakukan. **PARTIAL** berarti sebagian alur diuji, bukan berarti seluruh fiturnya sudah lulus.

| Skenario | Status | Bukti atau batasan |
|---|---|---|
| Tema aktif dan route WordPress | PASS | Tema Fresh Consultant aktif; Beranda, katalog, dan detail Pelatihan merespons HTTP 200. |
| Navigasi desktop dan mobile | PASS | Menu desktop, buka/tutup menu mobile, dan tombol Escape pernah diuji. |
| Pencarian dan filter katalog | PARTIAL | Pencarian kata kunci, filter sertifikasi, dan pengurutan (harga, judul) teruji. Filter kategori, metode, dan lokasi teruji pada slug tidak dikenal (hasil 0 + pesan kosong benar); uji positif menunggu istilah taxonomy ditambahkan di Dashboard. |
| Tab detail Pelatihan | PASS | Tab detail, termasuk Modul, pernah diuji. |
| Layout mobile detail Pelatihan | PARTIAL | Diperiksa pada viewport 375px: tanpa scroll horizontal, tab dapat digeser internal. Verifikasi pada perangkat fisik tetap disarankan. |
| Pendaftaran bertahap | PASS | Alur 3 tahap sampai kirim sukses teruji; kode pendaftaran terbit dan tersimpan sebagai data WordPress privat. |
| Form Kontak | PASS | Validasi input tidak valid dan pengiriman sukses teruji; pesan tersimpan sebagai data WordPress privat. |
| Sintaks PHP | PASS | Seluruh 21 file PHP tema lolos `php -l` tanpa error. |
| Kesesuaian semua halaman dengan desain referensi | NOT TESTED | Semua halaman belum diverifikasi ulang berdampingan dengan seluruh desain pada ukuran desktop, tablet, dan mobile. |

WordPress 7.1.5 terdeteksi pada lingkungan lokal saat audit dan tema aktif di sana. Ini bukan pengganti pengujian kompatibilitas pada semua versi WordPress yang didukung.

## Penggunaan AI

AI digunakan sebagai alat bantu selama pengerjaan, bukan untuk menggantikan pemahaman atau tanggung jawab developer. Perkiraan pembagian kontribusi proses adalah **60% developer dan 40% AI**. Angka ini perkiraan peran, bukan perhitungan baris kode.

### Bagian yang saya kerjakan sebagai developer

- Memahami kebutuhan tes dan menjelaskan tujuan proyek.
- Memberi konteks tentang website, WordPress, LocalWP, serta masalah yang terlihat.
- Memberi arahan desain dan memilih bagian yang perlu diprioritaskan.
- Menentukan batasan pengerjaan, termasuk menjaga data website.
- Meninjau usulan perubahan dan bertanggung jawab memahami serta memeriksa hasil sebelum diserahkan.

### Bagian yang dibantu AI

- Membantu membaca dan mengaudit struktur kode.
- Mengusulkan solusi dan membantu menulis atau memperbaiki beberapa bagian kode.
- Membantu menyusun README dan dokumentasi.
- Membantu menganalisis masalah serta menjalankan pemeriksaan teknis melalui alat.

AI ikut membantu implementasi dan pemeriksaan teknis. Karena itu saya tidak mengklaim bahwa seluruh kode ditulis manual oleh saya. Saya perlu memahami perubahan, mengulang pengujian yang relevan sendiri, dan menjelaskan keputusan teknisnya saat diminta.

## Repository

Kode tema tersedia di [GitHub — Fresh Consultant](https://github.com/fariqnganjuk/Fresh-Consultant). Perubahan berikutnya sebaiknya dibuat dalam commit kecil yang menjelaskan pekerjaan sebenarnya. Periksa file yang akan di-commit dan jangan unggah database, kredensial, file `wp-config.php`, atau data pribadi.

---

Dikembangkan sebagai bagian dari tes teknis Fullstack Website Developer di PT Arena Wisata Mandiri.
