<?php
declare(strict_types=1);

namespace Perpustakaan\Tests;

use PHPUnit\Framework\TestCase;
use Perpustakaan\Model\Buku;
use Perpustakaan\Model\KoleksiBuku;

/**
 * Sesi 11 — unit test PHPUnit.
 *
 * Letakkan di tests/ dan pastikan autoload-dev pada composer.json sudah
 * memetakan Perpustakaan\Tests\ ke tests/.
 *
 * Jalankan: ./vendor/bin/phpunit tests
 */
final class KoleksiBukuTest extends TestCase
{
    private KoleksiBuku $koleksi;

    protected function setUp(): void
    {
        // Dijalankan ulang sebelum SETIAP pengujian.
        $this->koleksi = new KoleksiBuku();
    }

    public function testItemYangDisimpanDapatDitemukanKembali(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO'));

        $hasil = $this->koleksi->cariByIsbn('978-1');
        $this->assertNotNull($hasil);
        $this->assertSame('PBO', $hasil->getJudul());
    }

    public function testMencariIsbnYangTidakAdaMengembalikanNull(): void
    {
        $this->assertNull($this->koleksi->cariByIsbn('tidak-ada'));
    }

    public function testKoleksiBaruBerisiNolItem(): void
    {
        $this->assertCount(0, $this->koleksi);
        $this->assertSame([], $this->koleksi->semua());
    }

    public function testFilterHanyaMengembalikanYangLolosPredikat(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO'));
        $this->koleksi->simpan(new Buku('978-2', 'Basis Data'));

        $hasil = $this->koleksi->filter(static fn(Buku $b): bool => $b->getJudul() === 'PBO');

        $this->assertCount(1, $hasil);
        $this->assertSame('PBO', $hasil->semua()[0]->getJudul());
    }

    public function testJumlahkanMenghitungTotalDenganBenar(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO'));
        $this->koleksi->simpan(new Buku('978-2', 'Java'));

        $total = $this->koleksi->jumlahkan(static fn(Buku $b): int => strlen($b->getJudul()));

        $this->assertSame(7.0, $total);
    }

    public function testMapMemetakanSeluruhItemKeLarikJudul(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO'));
        $this->koleksi->simpan(new Buku('978-2', 'Struktur Data'));

        $judulList = $this->koleksi->map(static fn(Buku $b): string => $b->getJudul());

        $this->assertSame(['PBO', 'Struktur Data'], $judulList);
    }

    public function testKelompokkanMengelompokkanBukuBerdasarkanKunci(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO'));
        $this->koleksi->simpan(new Buku('978-2', 'Pemrograman Web'));
        $this->koleksi->simpan(new Buku('978-3', 'Basis Data'));

        $kelompok = $this->koleksi->kelompokkan(static fn(Buku $b): string => $b->getJudul()[0]);

        $this->assertArrayHasKey('P', $kelompok);
        $this->assertArrayHasKey('B', $kelompok);
        $this->assertCount(2, $kelompok['P']);
        $this->assertCount(1, $kelompok['B']);
    }

    public function testSimpanIsbnSamaMenimpaDataLama(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO Edisi 1'));
        $this->koleksi->simpan(new Buku('978-1', 'PBO Edisi 2'));

        $this->assertCount(1, $this->koleksi);
        $this->assertSame('PBO Edisi 2', $this->koleksi->cariByIsbn('978-1')?->getJudul());
    }

    public function testKoleksiDapatDiiterasiDenganForeach(): void
    {
        $this->koleksi->simpan(new Buku('978-1', 'PBO'));
        $this->koleksi->simpan(new Buku('978-2', 'Java'));

        $daftarIsbn = [];
        foreach ($this->koleksi as $buku) {
            $daftarIsbn[] = $buku->getIsbn();
        }

        $this->assertSame(['978-1', '978-2'], $daftarIsbn);
    }

    public function testKonstruktorMenolakItemBukanBukuDenganTypeError(): void
    {
        $this->expectException(\TypeError::class);
        new KoleksiBuku(['bukan-buku']);
    }
}