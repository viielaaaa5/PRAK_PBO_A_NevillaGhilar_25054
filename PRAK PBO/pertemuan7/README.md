# Laporan Praktikum 07: Pemodelan Relasi Objek dan UML

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A 2025/2026 |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |

## 1. Ringkasan Soal

Praktikum 7 membahas pemodelan relasi objek (komposisi, agregasi, asosiasi, pewarisan, dan dependensi) beserta penerapannya dalam Class Diagram UML, Java, dan PHP pada studi kasus Sistem Perpustakaan.

Ketentuan dan implementasi yang diterapkan meliputi:

- Menerapkan relasi **komposisi** antara `Buku` dan `Bab`, di mana objek `Bab` dibuat di dalam `Buku` melalui `tambahBab()`, koleksi internal dilindungi dengan mengembalikan salinan tak-berubah (`List.copyOf`), dan stok buku divalidasi agar tidak negatif maupun berkurang saat habis.
- Menerapkan relasi **agregasi** antara `Jurusan` dan `Mahasiswa`, di mana objek `Mahasiswa` datang dari luar, menolak `null` dan duplikat NIM, serta tetap hidup setelah dikeluarkan dari `Jurusan`.
- Melengkapi kerangka layanan `PerpustakaanService` yang mengelola koleksi `Buku` dan anggota `Mahasiswa` secara agregasi serta menyediakan operasi `daftarkanAnggota`, `tambahKoleksi`, `cariKoleksi`, `pinjam`, dan `kembalikan`.
- Menerapkan padanan PHP (`relasi.php`) menggunakan enum `JenisKeanggotaan` dan `StatusKoleksi`, validasi stok, komposisi `Buku`–`Bab`, dan agregasi `Jurusan`–`Mahasiswa`.
- Melengkapi Class Diagram PlantUML (`perpustakaan-kerangka.puml`) termasuk turunan `Koleksi` (`Buku`, `Majalah`, `Skripsi`), `Anggota`, `Peminjaman`, enum, multiplicity, dan perbaikan relasi `Koleksi <|-- Bab` yang keliru.

## 2. Implementasi Java

### A. Kode Sebelum Perbaikan

Pada kode Java sebelum perbaikan, kerangka kelas `Buku`, `Jurusan`, dan `PerpustakaanService` masih berupa berkas starter dengan komentar `TODO` serta contoh implementasi awal pada lapisan layanan.

**Kode sebelum perbaikan Java:**

[Folder starter Java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/Materi%26Code%20Sebelumnya/pertemuan07/starter/java)

### B. Kode Setelah Perbaikan

Pada kode Java setelah perbaikan, seluruh aturan relasi komposisi, agregasi, dan layanan telah dilengkapi pada `model/Buku.java`, `model/Jurusan.java`, `service/PerpustakaanService.java`, dan dijalankan melalui `Main.java`.

Perbaikan yang dilakukan meliputi:

- Pada `Buku.java`: memvalidasi jumlah eksemplar tidak negatif, memvalidasi nomor dan judul bab di `tambahBab()`, membuat `Bab` hanya di dalam `Buku` (constructor `private`), mengembalikan `List.copyOf(bab)` pada `getBab()` sehingga `buku.getBab().clear()` ditolak dengan `UnsupportedOperationException`, dan menolak `kurangiStok()` ketika stok habis.
- Pada `Jurusan.java`: menolak `null` dan mencegah duplikasi berdasarkan NIM di `daftarkan()`, melepas referensi tanpa merusak objek asli di `keluarkan()`, serta mengembalikan `List.copyOf(mahasiswa)` di `getMahasiswa()`.
- Pada `PerpustakaanService.java`: menyimpan `koleksi`, `anggota`, dan catatan `pinjaman` dalam `Map`, serta menambahkan `daftarkanAnggota()`, `tambahKoleksi()`, `cariKoleksi()`, `pinjam()`, dan `kembalikan()`.

**Kode setelah perbaikan Java:**

[Folder src/java](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/java)

## 3. Implementasi PHP

### A. Kode Sebelum Perbaikan

Pada kode PHP sebelum perbaikan, berkas starter `relasi.php` dan `main.php` berisi implementasi dasar komposisi `Buku`–`Bab` dan agregasi `Jurusan`–`Mahasiswa` sebelum ditambahkan enum status dan jenis keanggotaan.

**Kode sebelum perbaikan PHP:**

[Folder starter PHP](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/Materi%26Code%20Sebelumnya/pertemuan07/starter/php)

### B. Kode Setelah Perbaikan

Pada kode PHP setelah perbaikan, implementasi di `relasi.php` diperluas agar selaras dengan rancangan domain pada diagram UML.

Perbaikan yang dilakukan meliputi:

- Menambahkan enum `JenisKeanggotaan` (`MAHASISWA`, `DOSEN`, `UMUM`) dan `StatusKoleksi` (`TERSEDIA`, `DIPINJAM`, `HILANG`).
- Melengkapi class `Bab` dengan getter `getNomor()` dan `getJudul()`.
- Memperbarui `Buku` agar menyimpan `$status`, menginstansiasi `Bab` di dalam `tambahBab()`, serta mengubah status menjadi `DIPINJAM` saat stok habis di `kurangiStok()` dan kembali `TERSEDIA` di `tambahStok()`.
- Memperbarui `Mahasiswa` dengan `$jenis` default `JenisKeanggotaan::MAHASISWA` dan menjaga `Jurusan` agar menolak duplikat NIM serta melepas mahasiswa tanpa merusak objeknya.

**Kode setelah perbaikan PHP:**

[Folder src/php](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/php)

## 4. Pemodelan UML

### A. Diagram Sebelum Perbaikan

Pada diagram awal, hanya terdapat kerangka `Koleksi`, `Bab`, dan `PerpustakaanService` dengan relasi yang salah (`Koleksi <|-- Bab`) serta beberapa bagian bertanda `TODO`.

**Diagram sebelum perbaikan:**

[Folder starter UML](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/Materi%26Code%20Sebelumnya/pertemuan07/starter/uml)

### B. Diagram Setelah Perbaikan

Diagram PlantUML (`perpustakaan-kerangka.puml`) dilengkapi dengan tiga turunan `Koleksi` (`Buku`, `Majalah`, `Skripsi`), `Anggota`, `Peminjaman`, `Jurusan`, `Mahasiswa`, enum `StatusKoleksi` & `JenisKeanggotaan`, serta relasi komposisi (`*--`), agregasi (`o--`), asosiasi (`-->`), dan dependensi (`..>`) beserta multiplicity di kedua ujung.

**Diagram setelah perbaikan:**

[Folder src/UML](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054/tree/main/PRAK%20PBO/pertemuan7/src/UML)

## 5. Bukti Eksekusi

### A. Eksekusi Java

**Sebelum perbaikan**

![Output Java sebelum perbaikan](../../SS%20Sebelum/Java/Pertemuan7.jpeg)

**Sesudah perbaikan**

![Output Java setelah perbaikan](../../SS%20Setelah/Java/Pertemuan7/p7.jpeg)

### B. Eksekusi PHP

**Sebelum perbaikan**

![Output PHP sebelum perbaikan](../../SS%20Sebelum/PHP/Pertemuan7.jpeg)

**Sesudah perbaikan**

![Output PHP setelah perbaikan](../../SS%20Setelah/PHP/Pertemuan7.jpeg)

### C. Class Diagram UML

**Sebelum perbaikan**

![Class diagram sebelum perbaikan](../../SS%20Sebelum/UML/PERTEMUAN7/CLASS%20DIAGRAM%20SEBELUM.jpg)

**Sesudah perbaikan**

![Class diagram setelah perbaikan](../../SS%20Setelah/UML/Pertemuan7/CLASS%20DIAGRAM.jpg)

## 6. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, komposisi ditandai oleh pembuatan objek bagian di dalam induk (`Buku` membuat `Bab`) dan getter yang mengembalikan salinan tak-berubah (`List.copyOf`), sedangkan agregasi menerima objek bagian dari luar (`Jurusan` menerima `Mahasiswa`) sehingga objek tetap hidup walau dilepas dari induknya.

Melalui praktikum ini, saya memahami cara memodelkan relasi objek pada Class Diagram UML beserta multiplicity-nya dan menerjemahkannya secara konsisten ke dalam kode Java dan PHP.
