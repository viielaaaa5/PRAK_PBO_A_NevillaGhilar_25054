package service;

import java.util.LinkedHashMap;
import java.util.Map;
import model.Buku;

/**
 * Kerangka lapisan layanan.
 * Pada sesi 7 cukup struktur dan tanda tangan method; isinya boleh minimal.
 * Lapisan ini akan diperdalam pada sesi 10 (exception) dan 12 (SOLID).
 *
 * TODO: sesuaikan seluruh isi berkas ini dengan class diagram Anda sendiri.
 *       Kelas dan method di sini hanya contoh awal.
 */
public class PerpustakaanService {

    private final Map<String, Buku> koleksi = new LinkedHashMap<>();

    public void tambahKoleksi(Buku buku) {
        if (buku == null) {
            throw new IllegalArgumentException("Buku tidak boleh null");
        }
        koleksi.put(buku.getNomorInduk(), buku);
    }

    public Buku cariKoleksi(String nomorInduk) {
        return koleksi.get(nomorInduk);
    }

    public void pinjam(String nomorAnggota, String nomorInduk) {
        if (nomorAnggota == null || nomorAnggota.isBlank()) {
            throw new IllegalArgumentException("Nomor anggota tidak boleh kosong");
        }
        Buku buku = cariKoleksi(nomorInduk);
        if (buku == null) {
            throw new IllegalArgumentException("Koleksi tidak ditemukan: " + nomorInduk);
        }
        if (!buku.tersedia()) {
            throw new IllegalStateException("Koleksi sedang tidak tersedia: " + nomorInduk);
        }
        buku.kurangiStok();
    }

    public void kembalikan(String nomorAnggota, String nomorInduk) {
        if (nomorAnggota == null || nomorAnggota.isBlank()) {
            throw new IllegalArgumentException("Nomor anggota tidak boleh kosong");
        }
        Buku buku = cariKoleksi(nomorInduk);
        if (buku == null) {
            throw new IllegalArgumentException("Koleksi tidak ditemukan: " + nomorInduk);
        }
        buku.tambahStok();
    }
}
