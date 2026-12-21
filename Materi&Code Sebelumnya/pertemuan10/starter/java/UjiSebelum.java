import id.ac.univpancasila.perpustakaan.exception.*;

public class UjiSebelum {
    static void ujiPinjam(LibraryServiceKotor svc, String idAnggota, String isbn) {
        boolean ok = svc.pinjam(idAnggota, isbn);
        System.out.printf("  Anggota %s meminjam ISBN '%s' ... %s%n",
                idAnggota, isbn, ok ? "[BERHASIL]" : "[GAGAL] alasan tidak diketahui");
    }

    public static void main(String[] args) {
        LibraryServiceKotor svc = new LibraryServiceKotor();
        svc.tambahBuku("111", "Pemrograman Berorientasi Objek", 1);
        svc.daftarkanAnggota("A-001");

        ujiPinjam(svc, "A-001", "111");
        ujiPinjam(svc, "A-001", "111");
        ujiPinjam(svc, "A-001", "999");
        ujiPinjam(svc, "X-999", "111");

        System.out.println("  " + new BukuTidakDitemukanException("999").getMessage());
        System.out.println("  " + new AnggotaTidakDitemukanException("X-999").getMessage());
        System.out.println("  " + new BukuSedangDipinjamException("111", "PBO").getMessage());
        System.out.println("  " + new BatasPinjamTerlampauiException("A-001", 3).getMessage());
    }
}
