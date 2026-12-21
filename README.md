# Praktikum Pemrograman Berorientasi Objek (PBO A)

| Keterangan | Detail |
|---|---|
| Nama | Nevilla Ghilar Apryanti |
| NPM | 4525210054 |
| Kelas | PBO A 2025/2026 |
| Mata Kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Adi Wahyu Pribadi, S.Si., M.Kom. |
| Repository | [PRAK_PBO_A_NevillaGhilar_25054](https://github.com/viielaaaa5/PRAK_PBO_A_NevillaGhilar_25054) |

---

## 1. Susunan Folder Repository

```text
PRAK_PBO_A_NevillaGhilar_25054/
├── Materi&Code Sebelumnya/   # Modul, slide, dan source code starter sebelum perbaikan
├── PRAK PBO/                 # Hasil pengerjaan, perbaikan kode, dan README tiap pertemuan
├── SS Sebelum/               # Screenshot kode dan output/error sebelum perbaikan (Java, PHP, UML)
├── SS Setelah/               # Screenshot hasil eksekusi setelah perbaikan (Java, PHP, UML)
└── README.md                 # Dokumentasi utama repository
```

1. [`Materi&Code Sebelumnya/`](Materi%26Code%20Sebelumnya) berisi materi praktikum serta kerangka kode awal (`starter`) sebelum diperbaiki.
2. [`PRAK PBO/`](PRAK%20PBO) berisi seluruh hasil pengerjaan praktikum (Java, PHP, UML, Maven, Composer, dan Laravel) beserta laporan `README.md` pada masing-masing pertemuan.
3. [`SS Sebelum/`](SS%20Sebelum) menyimpan bukti tangkapan layar kondisi awal program sebelum perbaikan.
4. [`SS Setelah/`](SS%20Setelah) menyimpan bukti tangkapan layar hasil pengujian setelah perbaikan dilakukan.

---

## 2. Daftar Laporan Praktikum

| Pertemuan | Materi | Laporan & Hasil | Kode Awal (`Materi&Code Sebelumnya`) |
|---|---|---|---|
| 1 | Git dan GitHub | [Pertemuan 1](PRAK%20PBO/Pertemuan1/README.md) | — |
| 2 | Kelas, Objek, dan Enkapsulasi | [Pertemuan 2](PRAK%20PBO/pertemuan2/README.md) | [Starter Pertemuan 2](Materi%26Code%20Sebelumnya/pertemuan2) |
| 3 | Class `RekeningBank` (Java & PHP) | [Pertemuan 3](PRAK%20PBO/pertemuan3/README.md) | [Starter Pertemuan 3](Materi%26Code%20Sebelumnya/pertemuan3) |
| 4 | Inheritance | [Pertemuan 4](PRAK%20PBO/pertemuan4/README.md) | [Starter Pertemuan 4](Materi%26Code%20Sebelumnya/pertemuan4) |
| 5 | Polimorphism | [Pertemuan 5](PRAK%20PBO/pertemuan5/README.md) | [Starter Pertemuan 5](Materi%26Code%20Sebelumnya/pertemuan5) |
| 6 | Interface, Abstract Class, dan Enum | [Pertemuan 6](PRAK%20PBO/pertemuan6/README.md) | [Starter Pertemuan 6](Materi%26Code%20Sebelumnya/pertemuan6) |
| 7 | Pemodelan Relasi Objek dan UML | [Pertemuan 7](PRAK%20PBO/pertemuan7/README.md) | [Starter Pertemuan 7](Materi%26Code%20Sebelumnya/pertemuan07) |
| 9 | Package, Namespace, dan Build Tool | [Pertemuan 9](PRAK%20PBO/pertemuan9/README.md) | [Starter Pertemuan 9](Materi%26Code%20Sebelumnya/pertemuan09) |
| 10 | Exception Handling dan Pemrograman Defensif | [Pertemuan 10](PRAK%20PBO/pertemuan10/README.md) | [Starter Pertemuan 10](Materi%26Code%20Sebelumnya/pertemuan10) |
| 11 | Collections, Generics, dan Operasi Fungsional | [Pertemuan 11](PRAK%20PBO/pertemuan11/README.md) | [Starter Pertemuan 11](Materi%26Code%20Sebelumnya/pertemuan11) |
| 12 | Prinsip SOLID & Design Pattern (Repository, Strategy, Factory, DI) | [Pertemuan 12](PRAK%20PBO/pertemuan12/README.md) | *(Menggunakan `LibraryServiceKotor` di dalam `pertemuan12`)* |
| 13 | Menelusuri dan Memodifikasi Aplikasi Laravel 13 (REST API) | [Pertemuan 13](PRAK%20PBO/pertemuan13/README.md) | [Starter Pertemuan 13](Materi%26Code%20Sebelumnya/pertemuan13) |

---

## 3. Panduan Menjalankan Program

### A. Java Dasar (Pertemuan 2–7)

Masuk ke folder `java` masing-masing pertemuan, lalu kompilasi ke folder output dan jalankan `Main`:

```powershell
# Contoh Pertemuan 2–6 (dari folder pertemuanX)
javac -d bin src/java/*.java
java -cp bin Main

# Contoh Pertemuan 7 (dari PRAK PBO\pertemuan7\src\java)
javac -d out Main.java model\Buku.java model\Jurusan.java service\PerpustakaanService.java
java -cp out Main
```

### B. Java Maven & JUnit (Pertemuan 9–12)

Pastikan JDK dan Maven sudah terpasang, lalu masuk ke folder yang memiliki `pom.xml`:

```powershell
# Menjalankan aplikasi (Pertemuan 9, 10, 12)
mvn clean compile exec:java

# Menjalankan unit test JUnit (Pertemuan 11, 12)
mvn test
```

### C. PHP CLI & Composer / PHPUnit (Pertemuan 2–12)

```powershell
# Menjalankan script PHP biasa (contoh Pertemuan 7)
php "PRAK PBO\pertemuan7\src\php\main.php"

# Menjalankan proyek Composer (contoh Pertemuan 10 / 12)
composer install
php Main.php

# Menjalankan unit test PHPUnit (Pertemuan 11)
.\vendor\bin\phpunit KoleksiBukuTest.php
```

### D. Laravel 13 REST API & Postman (Pertemuan 13)

Dari folder `PRAK PBO\pertemuan13\example-app`:

```powershell
composer run setup      # jika vendor/ atau .env belum disiapkan
php artisan migrate --seed
php artisan serve
```

Setelah server aktif di `http://127.0.0.1:8000`, endpoint `/api/buku/*`, `/api/anggota/*`, dan `/api/pinjam-buku/*` dapat diuji menggunakan Postman (detail payload dan header tersedia di [README Pertemuan 13](PRAK%20PBO/pertemuan13/README.md)).

---

## 4. Dokumentasi & Evaluasi

| Aspek | Keterangan |
|---|---|
| Kode sebelum perbaikan | Disimpan di [`Materi&Code Sebelumnya/`](Materi%26Code%20Sebelumnya) atau kelas `*Kotor` sebagai acuan awal. |
| Kode setelah perbaikan | Disimpan di [`PRAK PBO/`](PRAK%20PBO) sesuai struktur package/proyek tiap sesi. |
| Bukti sebelum perbaikan | Disimpan di [`SS Sebelum/`](SS%20Sebelum) (memperlihatkan output awal atau pesan error). |
| Bukti setelah perbaikan | Disimpan di [`SS Setelah/`](SS%20Setelah) (memperlihatkan hasil eksekusi dan unit test yang berhasil). |

---

## 5. Alur Git dan GitHub

```powershell
git status
git add .
git commit -m "Update laporan praktikum PBO"
git push -u origin main
```

1. `git status` — memeriksa berkas yang berubah atau belum dilacak.
2. `git add .` — menambahkan perubahan ke staging area.
3. `git commit -m "..."` — mencatat riwayat perubahan ke repository lokal.
4. `git push -u origin main` — mengirim commit ke repository GitHub.
