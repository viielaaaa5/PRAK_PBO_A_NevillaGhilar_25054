# Laporan Praktikum 13: Menelusuri dan Memodifikasi Aplikasi Laravel 13

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 13 membahas pembangunan REST API Sistem Perpustakaan menggunakan framework **Laravel 13** (PHP) dengan arsitektur MVC dan Eloquent ORM, migrasi basis data SQLite, validasi *request*, transaksi basis data, serta pengujian endpoint menggunakan Postman.

Ketentuan dan implementasi yang diterapkan meliputi:

- Merancang tiga tabel melalui migrasi Laravel: `buku` (`isbn`, `nama_penulis`, `title`, `jumlah_eksamplar`), `anggota` (`id_anggota`, `nama_anggota`), dan `peminjaman_buku` (`id_anggota`, `id_buku`, `tanggal_pinjam`, `tanggal_pengembalian` nullable dengan *foreign key* `cascadeOnDelete`).
- Menerapkan tiga model Eloquent (`Buku`, `Anggota`, `PeminjamanBuku`) lengkap dengan `$fillable`, `$casts`, dan relasi `hasMany` / `belongsTo`.
- Menyediakan 12 endpoint REST API pada `routes/api.php` (prefix `/api`) untuk operasi CRUD `buku`, `anggota`, dan `pinjam-buku`, dengan respons JSON otomatis untuk seluruh error pada `api/*` (dikonfigurasi di `bootstrap/app.php`).
- Menerapkan validasi input (termasuk `unique` ISBN/ID anggota, `exists` relasi, dan `after_or_equal:tanggal_pinjam`) serta pengelolaan stok buku otomatis dalam `DB::transaction` (mengurangi stok saat dipinjam, mengembalikan stok saat tanggal pengembalian diisi atau transaksi belum kembali dihapus, serta menolak peminjaman jika stok kosong dengan HTTP `422`).
- Menguji seluruh endpoint CRUD melalui **Postman** (`GET`, `POST`, `PATCH`, `DELETE`).

## 2. Migrasi Basis Data & Model Eloquent

Struktur basis data dan representasi objek domain berada di dalam proyek `pertemuan13/example-app/`.

### A. Migrasi Tabel (`database/migrations/`)

Tiga file migrasi utama digunakan untuk membentuk skema tabel perpustakaan: `buku` (dengan `isbn` unik dan `jumlah_eksamplar` bertipe *unsigned integer*), `anggota` (dengan kode `id_anggota` unik), dan `peminjaman_buku` (yang menghubungkan `id_anggota` dan `id_buku` ke tabel induknya dengan `cascadeOnDelete`).

**Kode setelah perbaikan:**

- [`2026_11_26_025215_create_buku_table.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/database/migrations/2026_11_26_025215_create_buku_table.php)
- [`2026_11_26_025257_create_anggota_table.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/database/migrations/2026_11_26_025257_create_anggota_table.php)
- [`2026_11_26_025307_create_peminjaman_buku_table.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/database/migrations/2026_11_26_025307_create_peminjaman_buku_table.php)

### B. Model Eloquent (`app/Models/`)

Tiga model Eloquent memetakan tabel basis data ke objek PHP beserta relasinya: `Buku` memiliki relasi `hasMany` ke `PeminjamanBuku` (dan *cast* `integer` pada `jumlah_eksamplar`), `Anggota` memiliki relasi `hasMany` ke `PeminjamanBuku`, dan `PeminjamanBuku` memiliki relasi `belongsTo` ke `Anggota` serta `Buku` (dengan *cast* `date` pada `tanggal_pinjam` dan `tanggal_pengembalian`).

**Kode setelah perbaikan:**

- [`Buku.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/app/Models/Buku.php)
- [`Anggota.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/app/Models/Anggota.php)
- [`PeminjamanBuku.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/app/Models/PeminjamanBuku.php)

## 3. Implementasi Routing & Controller API

Lapisan API menangani permintaan HTTP, validasi masukan, aturan bisnis peminjaman, dan pengembalian respons JSON.

### A. Routing & Konfigurasi API (`routes/api.php` & `bootstrap/app.php`)

File `routes/api.php` mendaftarkan 12 endpoint di bawah prefix `/api`:

- Buku: `GET /api/buku/get`, `POST /api/buku/create`, `PATCH /api/buku/update/{id}`, `DELETE /api/buku/delete/{id}`
- Anggota: `GET /api/anggota/get`, `POST /api/anggota/create`, `PATCH /api/anggota/update/{id}`, `DELETE /api/anggota/delete/{id}`
- Peminjaman: `GET /api/pinjam-buku/get`, `POST /api/pinjam-buku/create`, `PATCH /api/pinjam-buku/update/{id}`, `DELETE /api/pinjam-buku/delete/{id}`

Sementara itu, `bootstrap/app.php` mengaktifkan routing API dan mengatur `shouldRenderJsonWhen` agar seluruh error pada `api/*` otomatis dikembalikan sebagai JSON.

**Kode setelah perbaikan:**

- [`api.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/routes/api.php)
- [`app.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/bootstrap/app.php)

### B. File `BukuController.php`

File ini menangani operasi CRUD buku (`index`, `store`, `show`, `update`, `destroy`) dengan validasi terhadap `isbn` (wajib dan unik), `nama_penulis`, `title` (saat tambah data), dan `jumlah_eksamplar` (bilangan bulat minimal `0`), lalu mengembalikan respons JSON terstruktur beserta kode status HTTP yang sesuai (`201` saat berhasil dibuat).

**Kode setelah perbaikan:**

[`BukuController.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/app/Http/Controllers/BukuController.php)

### C. File `AnggotaController.php`

File ini menangani operasi CRUD anggota (`index`, `store`, `show`, `update`, `destroy`) dengan validasi `id_anggota` (wajib dan unik) serta `nama_anggota`, dan mengembalikan respons JSON yang konsisten.

**Kode setelah perbaikan:**

[`AnggotaController.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/app/Http/Controllers/AnggotaController.php)

### D. File `PeminjamanBukuController.php`

File ini menangani operasi CRUD peminjaman buku dengan *eager loading* relasi `with(['anggota', 'buku'])`. Sebelum mencatat peminjaman, controller memeriksa ketersediaan stok (mengembalikan HTTP `422` jika stok kosong). Pengurangan stok saat meminjam, pengembalian stok otomatis saat `tanggal_pengembalian` baru diisi, serta pemulihan stok saat menghapus peminjaman yang belum dikembalikan dibungkus di dalam `DB::transaction`.

**Kode setelah perbaikan:**

[`PeminjamanBukuController.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan13/example-app/app/Http/Controllers/PeminjamanBukuController.php)

## 4. Bukti Eksekusi (Postman)

Perintah untuk menjalankan server lokal dari folder `pertemuan13/example-app`:

```powershell
php artisan serve
```

*(Jika ekstensi SQLite dan `mbstring` belum aktif di `php.ini`, jalankan langsung dengan:)*

```powershell
php -d extension=mbstring -d extension=pdo_sqlite -d extension=sqlite3 -S 127.0.0.1:8000 -t public public\index.php
```

## A. Pengujian Endpoint Buku (Postman)
### Cek daftar buku
<img width="536" height="331" alt="image" src="https://github.com/user-attachments/assets/c3ad3b53-1f46-4f34-bcdd-f4bee7e1f375" />

### Update buku
<img width="527" height="437" alt="image" src="https://github.com/user-attachments/assets/659fe105-6ce8-4b8a-b489-aaef84df7f4a" />


## B. Pengujian Endpoint Anggota (Postman)
### Cek daftar anggota 
<img width="537" height="322" alt="image" src="https://github.com/user-attachments/assets/46543030-cdf4-432d-9033-c376292e0117" />

### Update Anggota 
<img width="541" height="429" alt="image" src="https://github.com/user-attachments/assets/0866da74-058a-4c9b-9598-7fc55d3fd944" />


## C. Pengujian Endpoint Peminjaman Buku (Postman)
### Catat peminjaman buku
<img width="530" height="436" alt="image" src="https://github.com/user-attachments/assets/daf4f997-1e5f-49be-a014-b6a681b20ecb" />

### Cek daftar peminjaman
<img width="533" height="439" alt="image" src="https://github.com/user-attachments/assets/12fddfe6-6d78-40e5-b7aa-9f2d0f596fde" />

### Pengembalian buku
<img width="535" height="437" alt="image" src="https://github.com/user-attachments/assets/7b10c467-d067-40fd-958b-8e864d9f29c5" />



## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, konsep pemrograman berorientasi objek seperti enkapsulasi, relasi antar entitas, pemisahan tanggung jawab antara model dan controller, validasi data, serta penanganan exception ke respons JSON diterapkan langsung dalam framework Laravel melalui Eloquent ORM dan REST API. Penggunaan `DB::transaction` juga menjaga konsistensi data stok buku ketika terjadi proses peminjaman, pengembalian, maupun penghapusan transaksi.

Melalui praktikum ini, saya memahami cara merancang migrasi basis data, membangun relasi model, membuat endpoint CRUD berbasis JSON di Laravel, serta menguji alur API secara langsung menggunakan Postman.
