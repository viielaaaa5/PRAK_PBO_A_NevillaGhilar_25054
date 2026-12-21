# Laporan Praktikum 07: Relasi Antar Kelas — Komposisi, Agregasi, Asosiasi & UML (Java & PHP)

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A 2025/2026 |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 7 membahas penerapan relasi antar kelas dalam pemrograman berorientasi objek—khususnya komposisi, agregasi, asosiasi, dan pewarisan—serta perancangan Class Diagram UML untuk studi kasus Sistem Perpustakaan Universitas Pancasila menggunakan Java dan PHP.

Ketentuan dan rancangan yang diterapkan meliputi:

- Pemodelan UML pada [`perpustakaan-kerangka.puml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/uml/perpustakaan-kerangka.puml) (`Koleksi`, `Buku`, `Majalah`, `Skripsi`, `Bab`, `Anggota`, `Peminjaman`, `Jurusan`, `Mahasiswa`, enum `StatusKoleksi`, enum `JenisKeanggotaan`, dan `PerpustakaanService`) berdasarkan [`deskripsi-kebutuhan.md`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/deskripsi-kebutuhan.md).
- Relasi **komposisi** antara `Buku` dan `Bab`: `Bab` dibuat di dalam `Buku` melalui `tambahBab(nomor, judul)`, tidak menerima objek `Bab` dari luar, dan daftar bab tidak dapat diubah langsung dari luar (`List.copyOf(bab)` di Java).
- Validasi data `Buku`: menolak jumlah eksemplar negatif, nomor bab tidak positif, judul bab kosong, dan mencegah pengurangan stok saat stok sudah nol.
- Relasi **agregasi** antara `Jurusan` dan `Mahasiswa`: objek `Mahasiswa` dibuat di luar `Jurusan`, pendaftaran menolak `null` serta mencegah duplikasi berdasarkan NIM, dan objek `Mahasiswa` tetap hidup setelah dikeluarkan dari `Jurusan`.
- Lapisan layanan `PerpustakaanService` dengan relasi agregasi terhadap `Buku` dan `Mahasiswa` (`daftarkanAnggota`, `tambahKoleksi`, `cariKoleksi`, `pinjam`, dan `kembalikan`).
- Penerapan enum `StatusKoleksi` dan `JenisKeanggotaan` serta perbandingan komposisi dan agregasi di Java dan PHP.

## 2. Implementasi Java

Implementasi Java terdiri atas empat file di dalam folder `pertemuan7/src/java/`, yaitu `model/Buku.java`, `model/Jurusan.java`, `service/PerpustakaanService.java`, dan `Main.java` sebagai program untuk menjalankan serta menguji relasi antar kelas tersebut.

### A. File `model/Buku.java`

File ini berisi class `Buku` dan nested class `Buku.Bab` yang menerapkan relasi **komposisi**. Constructor `Bab` dibuat `private` sehingga objek `Bab` hanya dapat dibuat di dalam `Buku` melalui method `tambahBab(int nomor, String judulBab)`.

Perubahan yang diterapkan meliputi validasi jumlah eksemplar tidak boleh negatif, validasi nomor bab harus positif dan judul bab tidak boleh kosong, pengembalian salinan koleksi tak-berubah dengan `List.copyOf(bab)`, serta pengelolaan stok (`tersedia`, `kurangiStok`, dan `tambahStok`) yang menolak pengurangan saat stok habis.

**Kode setelah perbaikan:**

[Buku.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/java/model/Buku.java)

### B. File `model/Jurusan.java`

File ini berisi class `Jurusan` dan nested class publik `Jurusan.Mahasiswa` yang menerapkan relasi **agregasi**. Objek `Mahasiswa` dibuat di luar `Jurusan` lalu didaftarkan ke dalamnya, sehingga objek tersebut tetap ada meskipun dikeluarkan dari `Jurusan`.

Perubahan yang diterapkan meliputi penolakan nilai `null` dan pencegahan duplikasi berdasarkan NIM pada method `daftarkan`, penghapusan referensi tanpa merusak objek asli pada method `keluarkan`, serta pengembalian salinan list tak-berubah pada method `getMahasiswa()`.

**Kode setelah perbaikan:**

[Jurusan.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/java/model/Jurusan.java)

### C. File `service/PerpustakaanService.java`

File ini merupakan kerangka lapisan layanan yang memiliki relasi **agregasi** terhadap `Buku` dan `Mahasiswa` menggunakan `Map` dan `Set`. Objek koleksi dan anggota diterima dari luar sehingga tetap hidup meskipun layanan tidak lagi digunakan.

Method yang tersedia meliputi `daftarkanAnggota`, `tambahKoleksi`, `cariKoleksi`, `pinjam` (dengan validasi keberadaan anggota dan buku, pencegahan pinjam ganda, serta pengecekan stok), dan `kembalikan`.

**Kode setelah perbaikan:**

[PerpustakaanService.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/java/service/PerpustakaanService.java)

### D. File `Main.java`

File ini digunakan untuk menguji relasi komposisi (`Buku` dan `Bab`) serta agregasi (`Jurusan` dan `Mahasiswa`). Program juga membuktikan perlindungan koleksi internal dengan mencoba memanggil `buku.getBab().clear()` yang ditolak melalui `UnsupportedOperationException`.

**Kode setelah perbaikan:**

[Main.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/java/Main.java)

## 3. Implementasi PHP

Implementasi PHP menggunakan dua file di dalam folder `pertemuan7/src/php/`, yaitu `relasi.php` yang memuat definisi enum dan class serta `main.php` untuk menjalankan demonstrasi program.

### A. File `relasi.php`

File ini berisi enum `JenisKeanggotaan` dan `StatusKoleksi`, serta class `Bab`, `Buku`, `Mahasiswa`, dan `Jurusan` dengan fungsi serupa versi Java. Class `Buku` menerapkan komposisi terhadap `Bab`, validasi eksemplar negatif, serta pembaruan stok dan status (`TERSEDIA`/`DIPINJAM`). Class `Jurusan` menerapkan agregasi terhadap `Mahasiswa` dengan pencegahan duplikasi NIM pada `daftarkan` dan pelepasan referensi tanpa merusak objek asli pada `keluarkan`.

**Kode setelah perbaikan:**

[`relasi.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/php/relasi.php)

### B. File `main.php`

File ini digunakan untuk menjalankan demonstrasi pembuatan objek `Buku` beserta `Bab` (komposisi) dan objek `Jurusan` beserta `Mahasiswa` (agregasi), sekaligus membuktikan bahwa objek `Mahasiswa` tetap ada setelah dikeluarkan dari `Jurusan`.

**Kode setelah perbaikan:**

[`main.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/php/main.php)

## 4. Bukti Eksekusi

### A. Eksekusi Java

**Sebelum perbaikan**

![Output Java sebelum perbaikan](screenshots/java-before.png)

**Sesudah perbaikan**

<img width="972" height="490" alt="p7" src="https://github.com/user-attachments/assets/9fccd9ba-d3fa-482f-aa58-ba668c01999e" />


### B. Eksekusi PHP

**Sebelum perbaikan**

![Output PHP sebelum perbaikan](screenshots/php-before.png)

**Sesudah perbaikan**

<img width="1068" height="451" alt="Pertemuan7" src="https://github.com/user-attachments/assets/2d5b3f82-c204-4408-ab8b-659a4bad1206" />


### C. Class Diagram UML

**Sebelum perbaikan**

<img width="732" height="507" alt="CLASS DIAGRAM SEBELUM" src="https://github.com/user-attachments/assets/d1758ad2-b34a-4245-b59a-cb5828c08189" />


Pada diagram UML awal, relasi antara `Koleksi` dan `Bab` keliru digambarkan sebagai pewarisan (`Koleksi <|-- Bab`), padahal `Bab` bukan sejenis `Koleksi`. Selain itu, class turunan (`Buku`, `Majalah`, `Skripsi`), `Anggota`, `Peminjaman`, `Jurusan`, `Mahasiswa`, enum, dan relasi lintas paket dengan `PerpustakaanService` belum terpetakan.

**Sesudah perbaikan**

<img width="1437" height="804" alt="CLASS DIAGRAM" src="https://github.com/user-attachments/assets/003eae14-0645-43a7-81bd-ce18cbfd9b58" />

Pada diagram UML setelah perbaikan, seluruh relasi telah disesuaikan dengan kebutuhan sistem:

- **Pewarisan (`<|--`)**: `Buku`, `Majalah`, dan `Skripsi` merupakan turunan dari `Koleksi`.
- **Komposisi (`*--`)**: `Buku "1" *-- "0..*" Bab : memiliki` (bab hanya ada di dalam buku) dan `Anggota "1" *-- "0..*" Peminjaman : melakukan`.
- **Agregasi (`o--`)**: `Jurusan "1" o-- "0..*" Mahasiswa : menaungi`, serta `PerpustakaanService` yang mengelola `Koleksi` dan `Anggota`.
- **Asosiasi (`-->`)**: `Peminjaman "0..*" --> "1" Koleksi : meminjam`, `Koleksi --> "1" StatusKoleksi`, dan `Anggota --> "1" JenisKeanggotaan`.
- **Dependensi (`..>`)**: `PerpustakaanService ..> Peminjaman : membuat`.

File diagram: [`perpustakaan-kerangka.puml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/uml/perpustakaan-kerangka.puml) | [`perpustakaan-class.drawio`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/uml/perpustakaan-class.drawio)

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, pemodelan relasi antar kelas pada Sistem Perpustakaan membantu membedakan secara jelas antara **komposisi** (`Buku`–`Bab`) dan **agregasi** (`Jurusan`–`Mahasiswa` serta `PerpustakaanService`). Penggunaan Class Diagram UML dan enum (`StatusKoleksi`, `JenisKeanggotaan`) juga membuat struktur sistem lebih terencana sebelum diimplementasikan di Java dan PHP.

Melalui praktikum ini, saya memahami cara menjaga siklus hidup objek bagian pada komposisi, melindungi koleksi internal agar tidak dapat dimodifikasi langsung dari luar, serta mencegah duplikasi dan menjaga konsistensi data pada relasi agregasi.
