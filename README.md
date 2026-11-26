# Lab9Web - PHP Modular

| | |
|---|---|
| **Nama** | Muhammad Alghofiqi |
| **NIM** | 312310207|
| **Prodi** | Teknik Informatika - Universitas Pelita Bangsa |
| **Mata Kuliah** | Pemrograman Web |
| **Praktikum** | 9 - PHP Modular (Function, Template, Routing) |

## Tujuan Project

Project ini melanjutkan aplikasi CRUD dari praktikum sebelumnya, lalu dipecah menjadi bagian-bagian kecil (modular):
template header/footer dipakai bersama, function umum dipindah ke file helper, dan semua halaman dibuka lewat satu
pintu masuk (`index.php`) dengan router berbasis whitelist.

## Kebutuhan Perangkat

- XAMPP / Laragon (Apache + MySQL/MariaDB)
- PHP 8.3.31 (ekstensi PDO MySQL aktif, bawaan XAMPP sudah aktif)
- Browser (Chrome/Firefox)
- Visual Studio Code

## Cara Menjalankan

1. Copy folder `Lab9Web` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin, lalu import file `project/database.sql`
   (akan membuat database `db_lab9web` dan tabel `users`).
4. Kalau user/password MySQL berbeda, ubah di `project/config/database.php`.
5. Buka di browser:
   - Latihan include/require: `http://localhost/Lab9Web/01_include_require/uji-include.php`
   - Latihan template: `http://localhost/Lab9Web/02_template/home.php`
   - Latihan function: `http://localhost/Lab9Web/03_function/`
   - Project modular (CRUD): `http://localhost/Lab9Web/project/`
6. Login dengan akun demo: **admin@mail.com** / **admin123**

## Struktur Direktori

```
Lab9Web/
├── 01_include_require/        
│   ├── pesan.php
│   ├── uji-include.php
│   ├── uji-require.php
│   ├── uji-include-gagal.php  
│   └── uji-require-gagal.php
├── 02_template/              
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── about.php
│   ├── profil.php
│   ├── kontak.php
│   └── style.css
├── 03_function/              
│   ├── index.php
│   ├── dasar.php             
│   ├── helpers.php           
│   ├── contoh-panggil.php
│   ├── suhu-nilai.php         
│   ├── belanja.php           
│   └── style.css
├── project/                   
│   ├── index.php            
│   ├── .htaccess              
│   ├── database.sql
│   ├── config/
│   │   ├── app.php            
│   │   └── database.php      
│   ├── views/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── dashboard.php
│   │   ├── about.php
│   │   └── 404.php
│   ├── helpers/
│   │   └── functions.php
│   ├── modules/
│   │   ├── user/
│   │   │   ├── list.php
│   │   │   ├── add.php
│   │   │   ├── edit.php
│   │   │   ├── delete.php
│   │   │   ├── form.php       
│   │   │   └── validasi.php   
│   │   └── auth/
│   │       ├── login.php
│   │       └── logout.php
│   └── assets/
│       ├── css/style.css
│       └── js/
├── screenshots/
└── README.md
```

## Daftar Rute

| Rute (`?page=`) | File | Butuh login | Keterangan |
|---|---|---|---|
| `dashboard` (default) | views/dashboard.php | tidak | Ringkasan jumlah pengguna & pengguna terbaru |
| `about` | views/about.php | tidak | Info aplikasi + contoh helper function |
| `user/list` | modules/user/list.php | ya | Daftar pengguna + pencarian |
| `user/add` | modules/user/add.php | ya | Form tambah pengguna |
| `user/edit&id=…` | modules/user/edit.php | ya | Form edit pengguna |
| `user/delete` | modules/user/delete.php | ya | Hapus (hanya POST + CSRF) |
| `auth/login` | modules/auth/login.php | tidak | Form login |
| `auth/logout` | modules/auth/logout.php | - | Logout (POST) |
| selain di atas | views/404.php | - | Status HTTP 404 |

Router hanya memuat file yang terdaftar di array `$routes`. Nilai `page` dari URL **tidak pernah** digabung langsung
menjadi path file, jadi input seperti `page=../config/database` atau `page[]=x` tetap menghasilkan 404.

## Langkah Praktikum

### 1. include dan require (Bagian C)

File `pesan.php` dipanggil dari `uji-include.php` dan `uji-require.php`. Lalu dibuat versi yang memanggil file yang tidak
ada (`pesan_x.php`) untuk melihat perbedaannya.

| include (file ada) | require (file ada) |
|---|---|
| ![](screenshots/10_uji_include.png) | ![](screenshots/11_uji_require.png) |

| include (file tidak ada) | require (file tidak ada) |
|---|---|
| ![](screenshots/12_include_file_tidak_ada.png) | ![](screenshots/13_require_file_tidak_ada.png) |

**Hasil pengamatan:** `include` hanya memunculkan *warning* dan baris "Sesudah pemanggilan" tetap dicetak.
`require` memunculkan *fatal error* sehingga eksekusi berhenti dan baris setelahnya tidak dijalankan.

### 2. Template layout (Bagian D + Latihan 1)

Halaman Home, Tentang, Profil, dan Kontak hanya berisi konten masing-masing. Header, navigasi, dan footer dimuat dengan
`require_once` dari `header.php` dan `footer.php`. Menu yang sedang dibuka ditandai tebal (active navigation).

| Home | Tentang |
|---|---|
| ![](screenshots/20_template_home.png) | ![](screenshots/21_template_about.png) |

| Profil | Kontak |
|---|---|
| ![](screenshots/22_template_profil.png) | ![](screenshots/23_template_kontak.png) |

**Analisis hasil:**
- Bagian yang dipakai bersama: awal dokumen HTML (`<head>`, CSS), judul aplikasi, navigasi, dan footer.
- Jika teks navigasi diubah di `header.php`, semua halaman ikut berubah karena semuanya memuat file yang sama.
- Konten halaman tidak diletakkan di `header.php` karena isinya berbeda di tiap halaman; header hanya untuk bagian yang sama.
- `require_once` lebih baik daripada copy-paste header karena perubahan cukup di satu file, kode tidak dobel,
  dan file tidak termuat dua kali.

### 3. Function (Bagian E + latihan function)

![](screenshots/30_function_dasar.png)

`helpers.php` berisi `formatRupiah()`, `e()`, `konversiCelciusKeFahrenheit()`, `tentukanStatusNilai()`, dan
`hitungTotal()`, lalu dipanggil dari dua halaman berbeda (`suhu-nilai.php` dan `belanja.php`).

Rentang predikat nilai yang dipakai: A ≥ 85, B ≥ 70, C ≥ 55, D ≥ 40, E < 40.

| Konversi suhu & predikat nilai | Total belanja |
|---|---|
| ![](screenshots/32_function_suhu_nilai.png) | ![](screenshots/33_function_total_belanja.png) |

Contoh `e()` untuk escaping (script tidak dijalankan browser, tapi tampil sebagai teks):

![](screenshots/31_function_contoh_panggil.png)

### 4. Library function project (Latihan 2)

`project/helpers/functions.php` berisi `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, ditambah
helper lain (`e()`, `url()`, `redirect()`, flash message, CSRF, cek login).

- `ringkasTeks()` dipakai di **dashboard** dan **user/list** (memotong alamat yang panjang).
- `validasiEmail()` dipakai di validasi **user/add** dan **user/edit**.
- `formatRupiah()` dan `hitungDiskon()` dipakai di halaman **about**.

![](screenshots/04_kode_helpers_functions.png)

![](screenshots/41_routing_about_helper.png)

### 5. Struktur direktori & router (Bagian F, G + Latihan 3)

![](screenshots/01_struktur_direktori.png)

![](screenshots/02_kode_router_index.png)

Pengujian routing:

| Uji | Hasil |
|---|---|
| `index.php` | Dashboard tampil |
| `?page=` (kosong) | Diarahkan ke dashboard |
| `?page=admin/rahasia` | 404 |
| `?page=../config/database` | 404 (path traversal ditolak) |
| `?page[]=x` (bukan string) | 404, tidak error |
| `?page=user/list` belum login | Diarahkan ke halaman login |

| Dashboard | 404 admin/rahasia |
|---|---|
| ![](screenshots/40_routing_dashboard.png) | ![](screenshots/42_routing_404_admin_rahasia.png) |

| Path traversal | Parameter array |
|---|---|
| ![](screenshots/43_routing_404_path_traversal.png) | ![](screenshots/44_routing_404_parameter_array.png) |

### 6. Refactoring CRUD (Bagian I + Latihan 4)

Semua halaman CRUD memakai template `views/header.php` dan `views/footer.php`, koneksi database hanya ada di
`config/database.php`, dan semua link memakai pola `index.php?page=...` lewat helper `url()`.

**Login (modul hanya bisa diakses setelah login)**

| Akses tanpa login | Login gagal |
|---|---|
| ![](screenshots/46_akses_tanpa_login_diarahkan.png) | ![](screenshots/47_login_gagal.png) |

**Read**

![](screenshots/50_crud_list_setelah_login.png)

**Create**

| Form tambah | Validasi gagal | Berhasil |
|---|---|---|
| ![](screenshots/51_crud_form_tambah.png) | ![](screenshots/52_crud_tambah_validasi_gagal.png) | ![](screenshots/53_crud_tambah_berhasil.png) |

**Update**

| Form edit | Berhasil |
|---|---|
| ![](screenshots/54_crud_form_edit.png) | ![](screenshots/55_crud_edit_berhasil.png) |

**Delete** (lewat form POST + token CSRF + konfirmasi)

| Berhasil hapus | Hapus akun sendiri ditolak | Akses delete lewat GET ditolak |
|---|---|---|
| ![](screenshots/57_crud_hapus_berhasil.png) | ![](screenshots/58_crud_hapus_akun_sendiri_ditolak.png) | ![](screenshots/59_crud_hapus_via_get_ditolak.png) |

**Lainnya**

| Pencarian | Edit ID tidak ada | Logout |
|---|---|---|
| ![](screenshots/56_crud_cari.png) | ![](screenshots/60_crud_edit_id_tidak_ada.png) | ![](screenshots/61_logout.png) |

### 7. Tantangan Mandiri

- [x] **Active navigation** - helper `menuAktif()` memberi class `aktif` sesuai rute yang dibuka.
- [x] **Pesan sukses/gagal** - helper `setFlash()` dan `tampilFlash()` (disimpan di session, tampil sekali).
- [x] **Pembatasan akses** - rute di `$butuhLogin` hanya bisa dibuka setelah login.
- [x] **URL rewrite** - file `.htaccess` sudah disiapkan (lihat bagian di bawah).

### 8. URL Rewrite dengan .htaccess (opsional)

![](screenshots/06_kode_htaccess.png)

Langkah mengaktifkan di XAMPP:
1. Buka `C:\xampp\apache\conf\httpd.conf`, pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so`
   tidak diberi tanda `#`.
2. Di bagian `<Directory "C:/xampp/htdocs">`, pastikan `AllowOverride All`.
3. Restart Apache.
4. Ubah `define('PRETTY_URL', false);` menjadi `true` di `project/config/app.php`
   supaya semua link yang dibuat helper `url()` ikut berubah.
5. Akses `http://localhost/Lab9Web/project/user/list`.

Path CSS memakai `BASE_URL` (helper `asset()`), jadi tampilan tidak rusak walaupun URL berubah menjadi `/user/list`.

### 9. Tampilan mobile

<img src="screenshots/62_tampilan_mobile.png" width="300">

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| `Cannot modify header information - headers already sent` saat redirect setelah simpan data, karena `header.php` sudah dicetak sebelum modul dijalankan. | Di `index.php`, file konten dijalankan dulu dengan `ob_start()` / `ob_get_clean()`, baru header dan footer dicetak. Cara ini juga membuat modul bisa mengatur `$judul` halaman. |
| Link berisi `/` ter-encode menjadi `%2F` (`page=user%2Flist`) karena memakai `http_build_query()`. | Nilai `page` ditulis langsung di helper `url()`, `http_build_query()` hanya untuk parameter tambahan seperti `id`. |
| Form tambah & edit isinya hampir sama, jadi kodenya dobel. | Form dipisah ke `modules/user/form.php` dan validasi ke `modules/user/validasi.php`, lalu dipanggil dari `add.php` dan `edit.php`. |
| Hapus data lewat link GET berbahaya (bisa terhapus hanya karena membuka URL). | Tombol hapus diubah menjadi form POST dengan token CSRF; akses GET ke `user/delete` ditolak. |
| Admin bisa menghapus akunnya sendiri saat sedang login. | Ditambah pengecekan: ID yang sama dengan session login tidak bisa dihapus. |

## Jawaban Pertanyaan Pemahaman

1. **Modularisasi** adalah teknik membagi program menjadi bagian kecil sesuai fungsi/tanggung jawabnya.
   Manfaatnya: kode bisa dipakai ulang, perubahan cukup di satu tempat, lebih mudah dicari dan diperbaiki saat error,
   dan pekerjaan bisa dibagi per modul dalam tim.
2. Jika file tidak ditemukan, **include** hanya memberi *warning* dan program lanjut, sedangkan **require** memberi
   *fatal error* dan program berhenti.
3. Konfigurasi database wajib ada (tanpa koneksi aplikasi tidak bisa jalan), jadi pakai `require`. Versi `_once`
   mencegah file termuat dua kali sehingga koneksi/variabel tidak dibuat ulang dan tidak terjadi error deklarasi ganda.
4. **Parameter** adalah variabel di deklarasi function (`function sapa($nama)`), **argumen** adalah nilai yang dikirim
   saat memanggil (`sapa("Rina")`), dan **nilai return** adalah hasil yang dikembalikan function ke pemanggil
   menggunakan `return` supaya bisa disimpan atau diolah lagi.
5. Karena header dan footer sama di semua halaman. Kalau dipisah, perubahan (misalnya menambah menu) cukup di satu file,
   file halaman jadi lebih pendek dan hanya berisi konten.
6. `index.php` menjadi titik masuk tunggal (front controller): membaca parameter `page`, mengecek rute yang diizinkan,
   mengecek login, lalu memuat template dan file konten yang sesuai.
7. Supaya hanya file yang memang ditentukan aplikasi yang bisa dimuat. Rute yang tidak terdaftar langsung 404, jadi
   pengguna tidak bisa memanggil file sembarangan.
8. Bisa terjadi *path traversal*, misalnya `page=../config/database` atau `page=../../windows/win.ini`, sehingga file
   yang tidak seharusnya dibuka ikut dimuat/dieksekusi, bocornya informasi, atau bahkan eksekusi kode.
9. **RewriteCond** adalah syarat: `!-f` dan `!-d` artinya aturan hanya berlaku jika yang diminta bukan file/folder asli
   (jadi CSS tetap bisa diakses). **RewriteRule** mengubah URL, contohnya `user/list` diteruskan menjadi
   `index.php?page=user/list`.
10. - **config**: koneksi database, pengaturan base URL.
    - **views**: header, navigasi, footer, dashboard, halaman 404.
    - **helpers**: format rupiah, escaping `e()`, validasi email, flash message, CSRF, redirect.
    - **modules**: halaman fitur seperti list/tambah/edit/hapus pengguna dan login/logout.
