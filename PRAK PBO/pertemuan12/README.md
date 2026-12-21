# Laporan Praktikum 12: Prinsip SOLID dan Design Pattern — Repository, Strategy, Factory & Dependency Injection (Java & PHP)

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A 2025/2026 |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 12 membahas refactoring Sistem Perpustakaan menggunakan prinsip **SOLID** (*Single Responsibility*, *Open-Closed*, dan *Dependency Inversion*) serta penerapan *design pattern* **Repository**, **Strategy**, **Simple Factory**, dan **Constructor Dependency Injection** manual pada Java dan PHP, lengkap dengan dokumentasi analisis pada [`REFACTORING.md`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/REFACTORING.md).

Ketentuan dan implementasi yang diterapkan meliputi:

- **Repository Pattern (DIP)**: memisahkan penyimpanan data dari aturan bisnis melalui interface `BookRepository` dan implementasi `InMemoryBookRepository` sehingga `LibraryService` tidak lagi membuat objek penyimpanan konkret secara langsung.
- **Strategy Pattern & Simple Factory (OCP)**: memisahkan perhitungan tarif denda ke interface `AturanDenda` dengan empat implementasi (`DendaMahasiswa` Rp1.000/hari, `DendaDosen` Rp500/hari, `DendaBebas` Rp0/hari, dan bukti OCP `DendaAlumni` Rp750/hari) yang dipilih melalui `AturanDendaFactory::untuk(...)` tanpa menyunting `LibraryService`.
- **Constructor Dependency Injection**: merakit objek konkret secara terpusat di titik masuk program (`Main.java` di Java dan `main.php` di PHP) lalu menyuntikkannya ke `LibraryService`.
- **Pengujian Terisolasi (JUnit)**: menguji `LibraryService` dengan `InMemoryBookRepository` serta repository tiruan yang selalu gagal (`FailingBookRepository`) pada `LibraryServiceTest.java`, selain 9 pengujian pada `RepositoryTest.java`.
- **Dokumentasi Refactoring**: merangkum temuan pelanggaran SOLID, tabel sebelum/sesudah, bukti OCP dan DIP, serta alasan bagian yang sengaja tidak diberi pattern pada `REFACTORING.md`.

## 2. Implementasi Java

Implementasi Java berupa proyek Maven di folder `pertemuan12/src/starter/java/` ([`pom.xml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/pom.xml)) dengan struktur package `id.ac.univpancasila.perpustakaan` yang memisahkan `repository`, `denda`, `service`, `model`, `exception`, dan pengujian unit.

### A. Repository Pattern (`repository/`)

Folder ini berisi interface `BookRepository` (`simpan`, `cariByIsbn`, `cariSemua`, `kurangiStok`) dan implementasi `InMemoryBookRepository` menggunakan `LinkedHashMap` serta salinan tak-berubah (`Collections.unmodifiableList`), di samping kelas generik `Repository<T>`.

**Kode setelah perbaikan:**

[Folder `repository/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/repository)

### B. Strategy & Factory Pattern (`denda/`)

Folder ini berisi interface `AturanDenda` (`hitung`, `nama`), empat strategi denda (`DendaMahasiswa`, `DendaDosen`, `DendaBebas`, dan `DendaAlumni`), serta `AturanDendaFactory` untuk memilih implementasi berdasarkan jenis anggota.

**Kode setelah perbaikan:**

[Folder `denda/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/denda)

### C. Refactoring Service (`LibraryServiceKotor.java` → `LibraryService.java`)

`LibraryService` kini menerima `BookRepository` dan `AturanDenda` melalui constructor (dengan validasi non-`null`) dan tidak lagi menginstansiasi penyimpanan konkret di dalam kelas. Seluruh operasi buku dan denda didelegasikan ke `repo` dan `aturanDenda`.

**Kode sebelum perbaikan:**

[LibraryServiceKotor.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/service/LibraryServiceKotor.java)

**Kode setelah perbaikan:**

[LibraryService.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/service/LibraryService.java)

### D. Titik Masuk & Unit Test (`Main.java`, `LibraryServiceTest.java`, `RepositoryTest.java`)

`Main.java` merakit `InMemoryBookRepository`, `AturanDendaFactory.untuk("mahasiswa")`, dan `LibraryService` secara manual sebelum menjalankan menu konsol interaktif dan ekspor laporan. Pada pengujian JUnit, `LibraryServiceTest.java` menguji DI dengan `InMemoryBookRepository`, perhitungan strategi denda + factory, serta kegagalan repository palsu `FailingBookRepository` (3 test), sedangkan `RepositoryTest.java` menjalankan 9 pengujian repository dan exception.

**Kode setelah perbaikan:**

- [Main.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/Main.java)
- [LibraryServiceTest.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/test/java/id/ac/univpancasila/perpustakaan/service/LibraryServiceTest.java)
- [RepositoryTest.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/java/src/test/java/id/ac/univpancasila/perpustakaan/repository/RepositoryTest.java)

## 3. Implementasi PHP

Implementasi PHP menggunakan proyek Composer PSR-4 di folder `pertemuan12/src/starter/PHP/` ([`composer.json`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/PHP/composer.json)) dengan dependensi `nesbot/carbon` dan `phpunit/phpunit`.

### A. Repository Pattern (`src/Repository/`)

Folder ini berisi interface `BookRepository` dan implementasi `InMemoryBookRepository` sebagai padanan versi Java untuk memisahkan detail penyimpanan dari logika bisnis.

**Kode setelah perbaikan:**

[`Folder src/Repository/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/PHP/src/Repository)

### B. Strategy & Factory Pattern (`src/Denda/`)

Folder ini berisi interface `AturanDenda`, kelas strategi `DendaMahasiswa`, `DendaDosen`, `DendaBebas`, dan `DendaAlumni`, serta `AturanDendaFactory` yang memakai ekspresi `match` untuk memilih strategi berdasarkan jenis anggota.

**Kode setelah perbaikan:**

[`Folder src/Denda/`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/PHP/src/Denda)

### C. Refactoring Service (`LibraryServiceKotor.php` → `LibraryService.php`)

`LibraryService` menerima `BookRepository` dan `AturanDenda` sebagai properti `private readonly` lewat constructor injection, memisahkan penyimpanan dan perhitungan denda dari aturan bisnis peminjaman.

**Kode sebelum perbaikan:**

[`LibraryServiceKotor.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/PHP/src/Service/LibraryServiceKotor.php)

**Kode setelah perbaikan:**

[`LibraryService.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/PHP/src/Service/LibraryService.php)

### D. File `main.php`

File ini merakit `InMemoryBookRepository`, `AturanDendaFactory::untuk('mahasiswa')`, dan `LibraryService` secara manual, menjalankan tujuh skenario percobaan peminjaman, menampilkan laporan fungsional lewat `PerpustakaanService::tampilkanLaporanFungsional($s)`, dan mengekspor `laporan_buku.txt` dengan penutupan berkas di blok `finally`.

**Kode setelah perbaikan:**

[`main.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan12/src/starter/PHP/main.php)

## 4. Bukti Eksekusi

### A. Eksekusi Java

Perintah untuk menjalankan program dan pengujian dari folder `pertemuan12/src/starter/java`:

```powershell
mvn compile exec:java
mvn test
```

Hasil pengujian: `Tests run: 12, Failures: 0, Errors: 0, Skipped: 0` (`RepositoryTest`: 9 lulus, `LibraryServiceTest`: 3 lulus).

**Sebelum perbaikan**

![Output Java sebelum perbaikan](../../SS%20Sebelum/Java/Pertemuan12.jpeg)

**Sesudah perbaikan**

![Output Java setelah perbaikan — tambah buku](../../SS%20Setelah/Java/Pertemuan12/1.jpeg)

![Output Java setelah perbaikan — tambah anggota dan peminjaman buku](../../SS%20Setelah/Java/Pertemuan12/2.jpeg)

![Output Java setelah perbaikan — laporan fungsional](../../SS%20Setelah/Java/Pertemuan12/3.jpeg)

![Output Java setelah perbaikan — ekspor laporan dan BUILD SUCCESS](../../SS%20Setelah/Java/Pertemuan12/4.jpeg)

### B. Eksekusi PHP

Perintah untuk menjalankan program dari folder `pertemuan12/src/starter/PHP`:

```powershell
php main.php
```

**Sesudah perbaikan**

![Output PHP setelah perbaikan](../../SS%20Setelah/PHP/Pertemuan12.jpeg)

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, penerapan prinsip SOLID (SRP, OCP, dan DIP) bersama *Repository Pattern*, *Strategy Pattern*, *Simple Factory*, dan *Constructor Dependency Injection* membuat arsitektur Sistem Perpustakaan menjadi lebih fleksibel dan mudah dirawat di Java maupun PHP. Penambahan jenis denda baru (`DendaAlumni`) cukup dengan membuat kelas baru dan menambahkan satu cabang di factory tanpa menyunting `LibraryService`.

Melalui praktikum ini, saya memahami cara memisahkan aturan bisnis dari detail penyimpanan, merakit dependensi di titik masuk program, serta menguji layanan secara terisolasi menggunakan *repository* tiruan (`FailingBookRepository`).
