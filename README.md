# Fresh Consultant Theme

Tema WordPress custom untuk **PT Fresh Galang Mandiri** (Fresh Consultant), dibuat sebagai tes teknis Fullstack Website Developer di PT Arena Wisata Mandiri. Tema dibangun dari nol (tanpa page builder) berdasarkan 3 desain yang diberikan.

## Halaman yang dikerjakan

| Halaman | File | Keterangan |
|---|---|---|
| Daftar Pelatihan (Beranda) | `archive-pelatihan.php`, `front-page.php` | Hero berfoto, pencarian, 5 filter, grid kartu Sertifikasi / Non Sertifikasi, pagination |
| Detail Pelatihan | `single-pelatihan.php` | Hero, bar info, tab navigasi, modul (accordion), persyaratan, fasilitas, training method, jadwal, form daftar, rekomendasi pelatihan |
| Form Pendaftaran 3 Langkah | `page-daftar.php` | Form bertahap dengan validasi dan notifikasi |

## Fitur

- Responsif (desktop, tablet, HP) dengan menu hamburger
- Custom Post Type **Pelatihan** dengan taksonomi Kategori, Jenis, Metode, dan Lokasi
- Filter dan pencarian yang berfungsi (lewat query WordPress)
- Pagination terpisah untuk bagian Sertifikasi dan Non Sertifikasi
- Form pendaftaran dengan validasi JavaScript (sisi klien) dan validasi PHP (sisi server)
- Kirim form lewat AJAX, notifikasi sukses/gagal (toast), data tersimpan di menu **Pendaftaran** pada dashboard
- Pengaman: nonce, `sanitize_*`, `esc_*`
- Efek: transisi hover, animasi antar langkah form, scroll halus, tab yang aktif otomatis saat scroll

## Cara install

### Kebutuhan
- WordPress 6.0 atau lebih baru
- PHP 7.4 atau lebih baru
- Disarankan memakai [LocalWP](https://localwp.com) untuk uji coba di komputer

### Langkah
1. Clone atau unduh repository ini.
   ```
   git clone https://github.com/taniadamya/fresh-consultant-theme.git
   ```
2. Salin folder `fresh-consultant-theme` ke `wp-content/themes/` pada instalasi WordPress.
   (Jika diunduh sebagai ZIP: Appearance > Themes > Add New > Upload Theme.)
3. Aktifkan tema di **Appearance > Themes > Fresh Consultant**.
4. Buka **Settings > Permalinks**, pilih **Post name**, klik **Save Changes**.
5. Buat halaman form: **Pages > Add New**, judul `Daftar`, pada **Template** pilih **Form Pendaftaran Bertahap**, lalu **Publish**.
6. Isi data master di menu **Pelatihan**:
   - **Jenis**: `Sertifikasi` dan `Non Sertifikasi` (slug `sertifikasi` dan `non-sertifikasi`)
   - **Kategori**: contoh `K3 & Safety`
   - **Metode**: contoh `Online`, `Offline`
   - **Lokasi**: contoh `Yogyakarta`
7. Tambahkan pelatihan di **Pelatihan > Tambah Pelatihan**, centang taksonomi di atas, dan atur Featured Image (jika kosong, dipakai gambar default).
8. Beranda otomatis menampilkan daftar pelatihan (lewat `front-page.php`).

### Struktur folder
```
fresh-consultant-theme/
├── assets/
│   ├── images/        logo dan foto
│   └── js/main.js     menu, tab, validasi form, AJAX
├── inc/post-types.php CPT dan taksonomi
├── template-parts/    kartu pelatihan (dipakai ulang)
├── archive-pelatihan.php
├── single-pelatihan.php
├── page-daftar.php
├── front-page.php
├── header.php / footer.php
├── functions.php
└── style.css
```

## Catatan dan batasan

- Email notifikasi (`wp_mail`) tidak terkirim di LocalWP karena tidak ada server email. Data tetap tersimpan di menu **Pendaftaran**.
- Isi modul, persyaratan, fasilitas, training method, dan jadwal pada halaman detail masih ditulis statis di template (belum menjadi field dashboard).
- Tanggal dan kota di kartu masih statis (contoh dari desain).
- Menu selain Beranda dan Pelatihan (Tentang Kami, Artikel, Aktivitas, Kontak) belum dibuat karena tidak ada di desain.
- Ikon pencarian di header belum berfungsi.
- File aset asli tidak disediakan, jadi logo, logo ISO/ALPK3, dan foto kartu saya crop sendiri dari gambar desain.
- Foto hero berasal dari [Vecteezy](https://www.vecteezy.com), dan foto pekerja di form pendaftaran juga saya siapkan sendiri. Semua foto dipakai hanya untuk keperluan tes ini.
- Langkah 2 dan 3 pada form bertahap adalah rancangan sendiri, karena desain hanya menampilkan langkah 1.
- Ratusan data pelatihan yang tampil saat demo adalah data contoh.

## Penjelasan penggunaan AI

Sesuai ketentuan tes, berikut penjelasan jujur tentang peran AI dan peran saya.

**AI yang dipakai:** Claude (Anthropic) lewat chat, dari awal sampai akhir pengerjaan.

### Dibantu AI (sebagian besar penulisan kode)
Saya meminta AI menulis draf kode, lalu saya salin, tempatkan, dan uji sendiri. Bagian yang kodenya ditulis AI:

| Bagian | Bantuan AI |
|---|---|
| `functions.php` | Setup tema, enqueue CSS/JS, helper gambar, handler AJAX |
| `header.php`, `footer.php` | Struktur HTML dan SVG ikon (kontak, sosial media) |
| `inc/post-types.php` | Custom Post Type dan taksonomi |
| `style.css` | CSS (variabel, layout, responsif, filter, pagination) |
| `single-pelatihan.php`, `archive-pelatihan.php`, `page-daftar.php`, `template-parts/` | Template dan query WordPress |
| `assets/js/main.js` | Validasi form, toast, form bertahap, tab scroll, menu hamburger |
| README | Draf awal dokumen ini |

### Yang saya kerjakan sendiri
- Mempelajari soal dan 3 desain, lalu menentukan urutan pengerjaan bersama AI
- Menyiapkan lingkungan kerja: instalasi LocalWP, Git, VS Code, akun dan repository GitHub, serta membuat site WordPress
- Menyalin kode dari AI ke file yang tepat, menyusunnya menjadi satu struktur tema, dan menjalankannya di WordPress
- Menyesuaikan kode secara manual agar mendekati desain: warna, teks, jarak, dan isi daftar pada halaman detail
- Menguji setiap bagian di browser dan membandingkannya dengan desain. Jika hasilnya belum sesuai atau terjadi error, saya melaporkannya ke AI (lewat screenshot atau pesan error) lalu menerapkan perbaikannya
- Contoh error yang saya temui dan selesaikan bersama AI: error `no space left on device` di LocalWP (saya bersihkan ruang disk lalu buat ulang site), kode salah tempat di `post-types.php`, dan teks nyasar di `footer.php`
- Menyiapkan aset: crop logo, logo ISO dan ALPK3, foto kartu dari gambar desain; menghapus latar logo (remove background); foto hero dari Vecteezy
- Membuat halaman dan data lewat dashboard WordPress (halaman Daftar, kategori, jenis, metode, lokasi, data pelatihan)
- Menguji form (kosong, format salah, sukses), memeriksa data di menu Pendaftaran, dan mengecek tampilan HP
- Commit bertahap dan push ke GitHub

Saya terbuka untuk menjelaskan cara kerja tiap bagian kode saat wawancara.

## Lisensi
Dibuat untuk keperluan tes teknis.