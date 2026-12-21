# Laporan Praktikum 10: Exception Handling dan Pemrograman Defensif

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 10 membahas penerapan *exception handling* dan pemrograman defensif pada Sistem Perpustakaan menggunakan Java dan PHP, mulai dari pembuatan *custom exception* yang membawa data, refactoring percabangan bersarang menjadi *guard clause*, validasi masukan pengguna, hingga penutupan berkas secara aman.

Ketentuan dan implementasi yang diterapkan meliputi:

- Hierarki *custom exception* berinduk abstrak `PerpustakaanException` (turunan `RuntimeException`) beserta empat turunannya yang menyimpan data penyebab kegagalan: `BukuTidakDitemukanException` (`isbn`), `AnggotaTidakDitemukanException` (`idAnggota`), `BukuSedangDipinjamException` (`isbn`, `judul`), dan `BatasPinjamTerlampauiException` (`idAnggota`, `batas`).
- Refactoring method `pinjam()` yang bersarang empat tingkat pada `LibraryServiceKotor` menjadi pola **guard clause** pada `LibraryService` dengan batas pinjam 3 buku.
- Penanganan seluruh kegagalan domain dalam satu blok `catch (PerpustakaanException e)` beserta pengambilan data spesifik dari tiap exception.
- Validasi input konsol secara defensif di Java (pilihan menu tidak valid, input kosong, huruf saat diminta angka, dan jumlah eksemplar `<= 0`) agar program tidak berhenti karena *stack trace*.
- Ekspor daftar buku ke berkas `laporan_buku.txt` menggunakan `try-with-resources` di Java dan blok `finally` di PHP.

## 2. Implementasi Java

Implementasi Java berupa proyek Maven di folder `pertemuan10/src/starter/java/` ([`pom.xml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/java/pom.xml)) dengan struktur package `id.ac.univpancasila.perpustakaan` yang terdiri atas `exception/`, `service/`, dan `Main.java`.

### A. Hierarki Exception (`exception/`)

Folder ini berisi class abstrak `PerpustakaanException` sebagai induk seluruh exception domain dan empat class turunannya (`AnggotaTidakDitemukanException`, `BatasPinjamTerlampauiException`, `BukuSedangDipinjamException`, dan `BukuTidakDitemukanException`). Setiap exception menyimpan data penyebab kegagalan dalam atribut privat beserta method getter.

**Kode sebelum perbaikan:**

[Starter `exception/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/Materi%26Code%20Sebelumnya/pertemuan10/starter/java/exception)

**Kode setelah perbaikan:**

[Folder `exception/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/exception)

### B. File `LibraryServiceKotor.java` & `LibraryService.java`

`LibraryServiceKotor.java` menyimpan implementasi awal method `pinjam()` dengan `if` bersarang empat tingkat yang hanya mengembalikan `false` tanpa alasan kegagalan. Pada `LibraryService.java`, alur tersebut direfaktor menggunakan *guard clause* sehingga setiap kondisi salah langsung melempar *custom exception* yang sesuai dan logika utama peminjaman tetap rata di kiri.

**Kode sebelum perbaikan:**

- [Starter `LibraryServiceKotor.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan10/starter/java/LibraryServiceKotor.java)
- [Starter `UjiSebelum.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan10/starter/java/UjiSebelum.java)

**Kode setelah perbaikan:**

- [LibraryServiceKotor.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/service/LibraryServiceKotor.java)
- [LibraryService.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/service/LibraryService.java)

### C. File `PerpustakaanService.java`

File ini menangani interaksi konsol secara defensif melalui method `tambahAnggota`, `tambahBuku`, dan `pinjamBuku`. Validasi dilakukan terhadap input kosong, angka tidak valid (`NumberFormatException`), serta jumlah eksemplar kurang dari atau sama dengan nol. Seluruh kegagalan domain ditangkap oleh satu blok `catch (PerpustakaanException e)` yang menampilkan detail spesifik dari tiap jenis exception.

**Kode setelah perbaikan:**

[PerpustakaanService.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/service/PerpustakaanService.java)

### D. File `Main.java`

File ini merupakan titik masuk program yang menyediakan menu interaktif (`0`–`3`) untuk menambah buku, menambah anggota, dan meminjam buku. Saat pengguna memilih keluar, method `eksporLaporan()` mengekspor daftar buku ke berkas `laporan_buku.txt` menggunakan `try-with-resources` (`PrintWriter` dan `FileWriter`) sehingga berkas tertutup otomatis meskipun terjadi `IOException`.

**Kode setelah perbaikan:**

[Main.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/Main.java)

## 3. Implementasi PHP

Implementasi PHP menggunakan proyek Composer dengan autoloading PSR-4 di folder `pertemuan10/src/starter/PHP/` ([`composer.json`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/PHP/composer.json)), yang terdiri atas `src/Exception/`, `src/Service/`, dan `Main.php`.

### A. Hierarki Exception (`src/Exception/`)

Folder ini berisi class abstrak `PerpustakaanException` beserta empat turunannya (`AnggotaTidakDitemukanException`, `BatasPinjamTerlampauiException`, `BukuSedangDipinjamException`, dan `BukuTidakDitemukanException`) yang membawa data penyebab kegagalan sesuai padanan Java.

**Kode sebelum perbaikan:**

[Starter `exceptions.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan10/starter/php/exceptions.php)

**Kode setelah perbaikan:**

[`Folder src/Exception/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/PHP/src/Exception)

### B. File `LibraryServiceKotor.php` & `LibraryService.php`

`LibraryServiceKotor.php` berisi versi awal method `pinjam()` dengan `if` bersarang empat tingkat, sedangkan `LibraryService.php` menerapkan refactoring *guard clause* yang langsung melempar *custom exception* untuk tiap kondisi tidak valid.

**Kode sebelum perbaikan:**

- [Starter `LibraryServiceKotor.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan10/starter/php/LibraryServiceKotor.php)
- [Starter `uji_sebelum.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan10/starter/php/uji_sebelum.php)

**Kode setelah perbaikan:**

- [`LibraryServiceKotor.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/PHP/src/Service/LibraryServiceKotor.php)
- [`LibraryService.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/PHP/src/Service/LibraryService.php)

### C. File `Main.php`

File ini menjalankan tujuh skenario percobaan peminjaman (berhasil, buku habis, buku tidak ditemukan, anggota tidak terdaftar, hingga batas pinjam terlampaui) dengan menangkap `PerpustakaanException`, kemudian memanggil fungsi `createReport()` untuk menulis `laporan_buku.txt` dan memastikan berkas ditutup secara manual di dalam blok `finally` menggunakan `fclose($fileHandle)`.

**Kode setelah perbaikan:**

[`Main.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan10/src/starter/PHP/Main.php)

## 4. Bukti Eksekusi

### A. Eksekusi Java

**Sesudah perbaikan**

![Output Java setelah perbaikan (menu tambah buku & anggota)](../../SS%20Setelah/Java/Pertemuan10/1.jpeg)

![Output Java setelah perbaikan (menu peminjaman buku)](../../SS%20Setelah/Java/Pertemuan10/2.jpeg)

### B. Eksekusi PHP

**Sebelum perbaikan**

![Output PHP sebelum perbaikan](../../SS%20Sebelum/PHP/Pertemuan10.jpeg)

**Sesudah perbaikan**

![Output PHP setelah perbaikan](../../SS%20Setelah/PHP/Pertemuan10.jpeg)

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, penggunaan *custom exception* yang membawa data serta refactoring *guard clause* membuat penanganan kesalahan pada Sistem Perpustakaan menjadi jauh lebih jelas, mudah dibaca, dan terstruktur di Java maupun PHP. Program juga tetap berjalan dengan wajar saat menerima masukan pengguna yang tidak valid karena seluruh kegagalan domain ditangani secara terpusat melalui `PerpustakaanException`.

Melalui praktikum ini, saya memahami cara merancang hierarki exception domain, membedakan kegagalan secara spesifik dalam satu blok `catch`, serta memastikan sumber daya berkas selalu tertutup dengan aman menggunakan `try-with-resources` pada Java dan blok `finally` pada PHP.
