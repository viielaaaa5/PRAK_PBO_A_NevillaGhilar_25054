<?php
declare(strict_types=1);

require_once __DIR__ . '/LibraryServiceKotor.php';
require_once __DIR__ . '/exceptions.php';

function ujiPinjam(LibraryServiceKotor $svc, string $idAnggota, string $isbn): void {
    $ok = $svc->pinjam($idAnggota, $isbn);
    $status = $ok ? '[BERHASIL]' : '[GAGAL] alasan tidak diketahui';
    echo "  Anggota {$idAnggota} meminjam ISBN '{$isbn}' ... {$status}", PHP_EOL;
}

$svc = new LibraryServiceKotor();
$svc->tambahBuku('111', 'Pemrograman Berorientasi Objek', 1);
$svc->daftarkanAnggota('A-001');

ujiPinjam($svc, 'A-001', '111');
ujiPinjam($svc, 'A-001', '111');
ujiPinjam($svc, 'A-001', '999');
ujiPinjam($svc, 'X-999', '111');

echo '  ', (new BukuTidakDitemukanException('999'))->getMessage(), PHP_EOL;
echo '  ', (new AnggotaTidakDitemukanException('X-999'))->getMessage(), PHP_EOL;
echo '  ', (new BukuSedangDipinjamException('111', 'PBO'))->getMessage(), PHP_EOL;
echo '  ', (new BatasPinjamTerlampauiException('A-001', 3))->getMessage(), PHP_EOL;
