# Laporan Praktikum 11: Collections, Generics, dan Operasi Fungsional

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 11 membahas penerapan *generics*, *typed collection*, operasi fungsional pada koleksi, serta penulisan *unit test* menggunakan JUnit 6 pada Java dan PHPUnit 11 pada PHP.

Ketentuan dan implementasi yang diterapkan meliputi:

- Membuat kelas generik `Repository<T>` di Java dengan `Function<T, String>` sebagai pengambil kunci, `LinkedHashMap` untuk menjaga urutan penyimpanan, `Optional<T>` pada pencarian (`cariById`), dan `List.copyOf` agar koleksi internal tidak bocor.
- Menulis *unit test* JUnit pada `RepositoryTest.java` (8 skenario uji: simpan dan temukan, cari ID tidak ada, hapus item, repository kosong, perlindungan koleksi *immutable* `UnsupportedOperationException`, menimpa ID yang sama, hapus ID tidak ada, serta urutan `cariSemua`).
- Membuat *typed collection* `KoleksiBuku` di PHP (mengimplementasikan `IteratorAggregate` dan `Countable`) beserta model `Buku` dan operasi fungsional (`simpan`, `cariByIsbn`, `semua`, `filter`, `map`, `jumlahkan`, dan `kelompokkan`).
- Menyiapkan proyek Composer (`composer.json`) dengan PHPUnit 11 dan autoload PSR-4, lalu menulis *unit test* pada `KoleksiBukuTest.php` (10 skenario uji / 17 *assertions*, termasuk pengujian `TypeError` saat memasukkan elemen selain `Buku`).

## 2. Implementasi Java

Implementasi Java berupa proyek Maven di folder `pertemuan11/starter/java/` ([`pom.xml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/java/pom.xml)) yang menggunakan `Repository.java` pada `src/main/java` dan `RepositoryTest.java` pada `src/test/java`.

### A. File `Repository.java`

File ini berisi class generik `Repository<T>` yang dapat menyimpan objek bertipe apa pun secara *type-safe* menggunakan kunci hasil fungsi `Function<T, String>`. Method yang diimplementasikan meliputi `simpan(T item)`, `cariById(String id)` yang mengembalikan `Optional<T>`, `cariSemua()` yang mengembalikan salinan tak-berubah (`List.copyOf`), `hapus(String id)`, dan `jumlah()`.

**Kode sebelum perbaikan:**

[Starter `Repository.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan11/starter/java/Repository.java)

**Kode setelah perbaikan:**

[Repository.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/java/src/main/java/id/ac/univpancasila/perpustakaan/Repository.java)

### B. File `RepositoryTest.java`

File ini berisi delapan pengujian otomatis menggunakan JUnit (`@BeforeEach`, `@Test`, `@DisplayName`) dengan *assertions* seperti `assertTrue`, `assertFalse`, `assertEquals`, dan `assertThrows`. Pengujian mencakup penyimpanan dan pencarian, pencarian ID kosong, penghapusan, keadaan awal kosong, perlindungan koleksi *immutable*, penimpaan ID yang sama, penghapusan ID tidak ada, serta konsistensi urutan penyimpanan.

**Kode sebelum perbaikan:**

[Starter `RepositoryTest.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan11/starter/java/RepositoryTest.java)

**Kode setelah perbaikan:**

[RepositoryTest.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/java/src/test/java/id/ac/univpancasila/perpustakaan/RepositoryTest.java)

## 3. Implementasi PHP

Implementasi PHP berupa proyek Composer di folder `pertemuan11/starter/php/` ([`composer.json`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/php/composer.json)) dengan autoload PSR-4 dan PHPUnit 11, yang terdiri atas `Buku.php`, `KoleksiBuku.php`, dan `KoleksiBukuTest.php`.

### A. File `Buku.php`

File ini berisi `final class Buku` yang bersifat *immutable* menggunakan *constructor property promotion* `readonly` untuk atribut `$isbn` dan `$judul`, lengkap dengan getter `getIsbn()` dan `getJudul()`.

**Kode setelah perbaikan:**

[`Buku.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/php/Buku.php)

### B. File `KoleksiBuku.php`

File ini merupakan *typed collection* sebagai padanan *generics* di PHP yang mengimplementasikan `IteratorAggregate` (dapat diiterasi dengan `foreach`) dan `Countable` (dapat dihitung dengan `count()`). Method yang tersedia meliputi `simpan`, `cariByIsbn`, `semua`, serta operasi fungsional `filter`, `map`, `jumlahkan`, dan `kelompokkan`.

**Kode sebelum perbaikan:**

[Starter `KoleksiBuku.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan11/starter/php/KoleksiBuku.php)

**Kode setelah perbaikan:**

[`KoleksiBuku.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/php/KoleksiBuku.php)

### C. File `KoleksiBukuTest.php`

File ini berisi sepuluh pengujian otomatis PHPUnit (17 *assertions*) yang menguji penyimpanan dan pencarian buku, pengembalian `null` untuk ISBN yang tidak ada, koleksi baru kosong, operasi fungsional (`filter`, `jumlahkan`, `map`, `kelompokkan`), penimpaan ISBN yang sama, iterasi `foreach`, serta validasi `TypeError` ketika konstruktor menerima item selain objek `Buku`.

**Kode sebelum perbaikan:**

[Starter `KoleksiBukuTest.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan11/starter/php/KoleksiBukuTest.php)

**Kode setelah perbaikan:**

[`KoleksiBukuTest.php`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan11/starter/php/KoleksiBukuTest.php)

## 4. Bukti Eksekusi

### A. Eksekusi Java

Perintah untuk menjalankan pengujian dari folder `pertemuan11/starter/java`:

```powershell
mvn test
```

Hasil pengujian: `Tests run: 8, Failures: 0, Errors: 0, Skipped: 0`.

**Sebelum perbaikan**

![Output Java sebelum perbaikan](../../SS%20Sebelum/Java/Pertemuan11.jpeg)

**Sesudah perbaikan**

![Output Java setelah perbaikan (proses build Maven)](../../SS%20Setelah/Java/Pertemuan11/1.jpeg)

![Output Java setelah perbaikan (hasil 8 unit test)](../../SS%20Setelah/Java/Pertemuan11/2.jpeg)

### B. Eksekusi PHP

Perintah untuk menjalankan pengujian dari folder `pertemuan11/starter/php`:

```powershell
.\vendor\bin\phpunit KoleksiBukuTest.php
```

Hasil pengujian: `OK (10 tests, 17 assertions)`.

**Sebelum perbaikan**

![Output PHP sebelum perbaikan](../../SS%20Sebelum/PHP/Pertemuan11.jpeg)

**Sesudah perbaikan**

![Output PHP setelah perbaikan](../../SS%20Setelah/PHP/Pertemuan11.jpeg)

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, penerapan *generics* pada `Repository<T>` di Java dan *typed collection* `KoleksiBuku` di PHP memungkinkan pengelolaan koleksi data secara aman, terstruktur, dan dapat diuji dengan baik. Penggunaan `Optional<T>`, salinan tak-berubah (`List.copyOf`), dan operasi fungsional seperti `filter`, `map`, `jumlahkan`, serta `kelompokkan` juga membuat kode lebih ringkas dan minim kesalahan.

Melalui praktikum ini, saya memahami cara merancang koleksi *type-safe* di Java dan PHP sekaligus memverifikasi kebenaran perilaku program secara otomatis menggunakan JUnit dan PHPUnit.
