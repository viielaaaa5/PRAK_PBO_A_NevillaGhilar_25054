package id.ac.univpancasila.perpustakaan.exception;

public class BatasPinjamTerlampauiException extends PerpustakaanException {
    private final String idAnggota;
    private final int batas;

    public BatasPinjamTerlampauiException(String idAnggota, int batas) {
        super("Anggota (" + idAnggota + ") telah mencapai batas peminjaman (" + batas + " buku)");
        this.idAnggota = idAnggota;
        this.batas = batas;
    }

    public String getIdAnggota() {
        return this.idAnggota;
    }

    public int getBatas() {
        return this.batas;
    }
}
