# Laporan Praktikum 09: Package, Namespace, dan Build Tool

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A 2025/2026 |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 9 membahas restrukturisasi proyek Sistem Perpustakaan menjadi proyek **Maven** dengan struktur folder baku (`src/main/java`), pembagian *package* berdasarkan domain terbalik (`id.ac.univpancasila.perpustakaan`), serta penambahan dependensi eksternal menggunakan build tool.

Ketentuan dan implementasi yang diterapkan meliputi:

- Membentuk proyek Maven lengkap dengan `pom.xml` (groupId `id.ac.univpancasila`, artifactId `perpustakaan-prak09`, `maven.compiler.release` `21`, serta konfigurasi `exec-maven-plugin`).
- Membagi kode ke dalam sub-package `model` (`Anggota`, `Buku`, `Peminjaman`), `service` (`PerpustakaanService`), `util` (`Format`), dan titik masuk `App`.
- Menambahkan dependensi eksternal `com.github.freva:ascii-table:1.8.0` pada `pom.xml` dan memakainya di `App.java` untuk menampilkan tabel koleksi buku serta daftar transaksi peminjaman di terminal.
- Menghitung jatuh tempo dan denda keterlambatan pada `PerpustakaanService` (Rp1.000/hari untuk Mahasiswa, Rp500/hari untuk Dosen, bebas denda untuk kategori lain, dan batas maksimal 3 pinjaman aktif).

## 2. Implementasi Java (Maven)

### A. Kode Sebelum Perbaikan

Pada berkas starter sebelum perbaikan, proyek belum memiliki folder `src/main/java` maupun kode sumber aplikasi, dan `pom.xml` masih berisi placeholder `TODO` pada `groupId`, `artifactId`, `version`, `maven.compiler.release`, serta belum memiliki dependensi eksternal. Ketika perintah `mvn exec:java` dijalankan pada proyek starter, Maven mengalami `BUILD FAILURE` karena class `App` belum ada dan konfigurasi `pom.xml` belum lengkap.

**Kode sebelum perbaikan Java:**

- [Folder starter Java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/Materi%26Code%20Sebelumnya/pertemuan09/09-package-namespace-dan-build-tool/starter/java)
- [Starter `pom.xml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/Materi%26Code%20Sebelumnya/pertemuan09/09-package-namespace-dan-build-tool/starter/java/pom.xml)
- [Starter PHP (acuan Composer PSR-4)](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/Materi%26Code%20Sebelumnya/pertemuan09/09-package-namespace-dan-build-tool/starter/php)

### B. Kode Setelah Perbaikan

Pada proyek setelah perbaikan, struktur Maven telah dibangun di `PRAK PBO/pertemuan9/` dengan `pom.xml` dan source root `src/main/java/id/ac/univpancasila/perpustakaan/`.

Perbaikan yang dilakukan meliputi:

- Melengkapi [`pom.xml`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/pom.xml) dengan koordinat proyek `id.ac.univpancasila:perpustakaan-prak09:1.0-SNAPSHOT`, versi compiler Java `21`, dependensi `com.github.freva:ascii-table:1.8.0`, dan `exec-maven-plugin` yang mengarah ke `id.ac.univpancasila.perpustakaan.App`.
- Membuat package [`model`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model) berisi [`Anggota.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model/Anggota.java), [`Buku.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model/Buku.java) (komposisi `Bab`), dan [`Peminjaman.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model/Peminjaman.java).
- Membuat package [`service`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/service) berisi [`PerpustakaanService.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/service/PerpustakaanService.java) untuk mengelola koleksi, pendaftaran anggota, peminjaman, pengembalian, dan perhitungan denda.
- Membuat package [`util`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/util) berisi [`Format.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/util/Format.java) untuk memformat mata uang Rupiah dan tanggal berbahasa Indonesia.
- Membuat [`App.java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/blob/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/App.java) yang mengisi data buku, anggota, simulasi peminjaman & pengembalian terlambat 5 hari, serta menampilkan tabel koleksi dan transaksi memakai `AsciiTable.getTable(...)`.

**Kode setelah perbaikan Java:**

[Folder `src/main/java`](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan)

## 3. Menjalankan Program

Dari folder `PRAK PBO/pertemuan9`, jalankan perintah berikut:

```powershell
mvn clean compile exec:java
```

## 4. Bukti Eksekusi

### Eksekusi Java (Maven)

**Sebelum perbaikan**

![Output Java sebelum perbaikan](../../SS%20Sebelum/Java/Pertemuan9.jpeg)

**Sesudah perbaikan**

![Output Java setelah perbaikan — tabel koleksi dan transaksi](../../SS%20Setelah/Java/Pertemuan9/1.jpeg)

![Output Java setelah perbaikan — simulasi denda keterlambatan](../../SS%20Setelah/Java/Pertemuan9/2.jpeg)

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, struktur standar Maven (`src/main/java`) dan kesesuaian deklarasi `package` dengan lokasi folder sangat penting agar kompilator dan *build tool* dapat menemukan kelas antar-package dengan benar. Penambahan dependensi eksternal `ascii-table` melalui `pom.xml` juga mempermudah penyajian data tabel di terminal tanpa perlu mengunduh file `.jar` secara manual.

Melalui praktikum ini, saya memahami cara menata proyek Java dengan Maven, memisahkan kode ke dalam package `model`, `service`, dan `util`, serta mengelola dependensi eksternal secara terstruktur.
