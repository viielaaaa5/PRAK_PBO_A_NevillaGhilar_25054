package id.ac.univpancasila.perpustakaan.exception;

public abstract class PerpustakaanException extends RuntimeException {
    public PerpustakaanException(String message) {
        super(message);
    }
}
