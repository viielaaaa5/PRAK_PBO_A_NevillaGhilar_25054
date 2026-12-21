# Laporan Praktikum 09: Package, Build Tool Maven, dan Dependensi Eksternal (Java)

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A <img width="640" height="216" alt="2" src="https://github.com/user-attachments/assets/5da9c611-0a37-40d9-872e-bfa5457a5aa6" />
<img width="1066" height="799" alt="1" src="https://github.com/user-attachments/assets/8826d778-dc62-41ec-b286-29925c960ac2" />
|
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 9 membahas penataan proyek Sistem Perpustakaan Universitas Pancasila menjadi proyek Maven yang terstruktur menggunakan konvensi package domain terbalik serta pengelolaan dependensi eksternal.

Ketentuan dan implementasi yang diterapkan meliputi:

- Mengatur struktur direktori baku Maven (`src/main/java/...`) dengan package `id.ac.univpancasila.perpustakaan` dan sub-package `model`, `service`, serta `util`.
- Melengkapi `pom.xml` dengan koordinat proyek (`id.ac.univpancasila:perpustakaan-prak09:1.0-SNAPSHOT`), target kompilasi Java 21 (`maven.compiler.release`), `maven-compiler-plugin`, dan `exec-maven-plugin` (`mainClass: id.ac.univpancasila.perpustakaan.App`).
- Menambahkan dan menggunakan dependensi eksternal `com.github.freva:ascii-table:1.8.0` (`AsciiTable`) untuk menampilkan tabel daftar koleksi buku dan daftar transaksi peminjaman secara rapi di terminal.
- Menerapkan model domain `Buku` (beserta nested class `Bab` untuk komposisi), `Anggota`, dan `Peminjaman`.
- Menerapkan lapisan layanan `PerpustakaanService` dengan pengelolaan koleksi, pendaftaran anggota, batas maksimal 3 peminjaman aktif per anggota, pengembalian, serta perhitungan denda keterlambatan (Mahasiswa Rp1.000/hari, Dosen Rp500/hari, lainnya bebas denda).
- Menyediakan class utilitas `Format` untuk pemformatan tanggal (`dd MMMM yyyy`) dan mata uang Rupiah dengan locale Indonesia.

## 2. Konfigurasi Maven (`pom.xml`)

File `pom.xml` digunakan untuk mendefinisikan identitas proyek, versi Java, dependensi eksternal, dan plugin build/eksekusi. Konfigurasi yang diterapkan mencakup koordinat proyek `id.ac.univpancasila:perpustakaan-prak09:1.0-SNAPSHOT`, kompilasi Java 21, dependensi `com.github.freva:ascii-table:1.8.0`, plugin `maven-compiler-plugin` versi `3.13.0`, serta `exec-maven-plugin` versi `3.5.0` dengan kelas utama `id.ac.univpancasila.perpustakaan.App`.

**Kode setelah perbaikan:**

[pom.xml](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/pom.xml)

## 3. Implementasi Java

Implementasi Java terdiri atas enam file di dalam `pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/`, yang dipisahkan berdasarkan lapisan `model`, `service`, `util`, dan titik masuk utama `App.java`.

### A. File `model/Buku.java`

File ini berisi class `Buku` dan nested class `Buku.Bab` yang menerapkan relasi **komposisi**. Constructor `Bab` dibuat `private` sehingga hanya dapat dibuat di dalam `Buku` melalui `tambahBab(int nomor, String judulBab)`. Class ini juga memvalidasi jumlah eksemplar tidak boleh negatif, mengembalikan salinan tak-berubah pada `getBab()` dengan `List.copyOf(bab)`, serta mengelola stok (`tersedia`, `kurangiStok`, dan `tambahStok`).

**Kode setelah perbaikan:**

[Buku.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model/Buku.java)

### B. File `model/Anggota.java`

File ini berisi class `Anggota` yang menyimpan `nomorAnggota`, `nama`, dan `jenisKeanggotaan` dengan atribut `final` serta validasi agar nomor anggota dan nama tidak boleh kosong atau hanya berisi spasi.

**Kode setelah perbaikan:**

[Anggota.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model/Anggota.java)

### C. File `model/Peminjaman.java`

File ini mencatat transaksi peminjaman buku oleh anggota, meliputi `idPeminjaman`, `anggota`, `buku`, `tanggalPinjam`, `tanggalJatuhTempo` (otomatis dihitung dari `tanggalPinjam.plusDays(lamaHari)`), serta `tanggalKembali` beserta method `sudahKembali()`. Constructor memvalidasi agar ID peminjaman tidak kosong dan objek `anggota` serta `buku` tidak `null`.

**Kode setelah perbaikan:**

[Peminjaman.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/model/Peminjaman.java)

### D. File `service/PerpustakaanService.java`

File ini berfungsi sebagai lapisan layanan untuk mengelola daftar koleksi buku, anggota, dan transaksi peminjaman. Method yang disediakan meliputi `tambahKoleksi`, `cariKoleksi`, `daftarkanAnggota`, `cariAnggota`, `pinjam` (mengecek keberadaan anggota/buku, ketersediaan stok, dan batas maksimal 3 pinjaman aktif), `kembalikan` (memperbarui tanggal kembali dan menambah stok), serta `hitungDenda` berdasarkan keterlambatan dan jenis keanggotaan.

**Kode setelah perbaikan:**

[PerpustakaanService.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/service/PerpustakaanService.java)

### E. File `util/Format.java`

File ini berisi class utilitas `Format` dengan constructor privat untuk mencegah instansiasi. Method yang tersedia adalah `formatRupiah(long nominal)` dan `formatTanggal(LocalDate tanggal)` dengan pola `dd MMMM yyyy` menggunakan locale Indonesia (`Locale.of("id", "ID")`).

**Kode setelah perbaikan:**

[Format.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/util/Format.java)

### F. File `App.java`

File ini merupakan titik masuk utama aplikasi yang mensimulasikan penambahan koleksi buku beserta bab, pendaftaran anggota, peminjaman dan pengembalian terlambat, perhitungan denda keterlambatan, serta pencetakan tabel daftar koleksi buku dan transaksi peminjaman menggunakan `AsciiTable`.

**Kode setelah perbaikan:**

[App.java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan9/src/main/java/id/ac/univpancasila/perpustakaan/App.java)

## 4. Bukti Eksekusi

### A. Eksekusi Java (Maven)

Perintah untuk menjalankan program dari folder `pertemuan9`:

```powershell
mvn compile exec:java
```

**Sebelum perbaikan**


**Sesudah perbaikan**

<img width="640" height="216" alt="2" src="https://github.com/user-attachments/assets/1c726e38-ced1-4226-9522-338314df5ea9" />
<img width="1066" height="799" alt="1" src="https://github.com/user-attachments/assets/600227c0-8b0b-4eab-bf0c-d5a06b555a07" />

## 5. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, penerapan struktur proyek baku Maven dan konvensi package domain terbalik (`id.ac.univpancasila.perpustakaan`) membuat kode Sistem Perpustakaan menjadi lebih rapi, terorganisasi, dan mudah dikembangkan dengan pemisahan lapisan `model`, `service`, dan `util`.

Melalui praktikum ini, saya memahami cara mengonfigurasi `pom.xml`, mengelola plugin build/eksekusi Maven, serta mengintegrasikan dependensi eksternal (`ascii-table`) agar keluaran aplikasi di terminal lebih informatif dan mudah dibaca.
