<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;
use PHPUnit\Framework\TestCase;

final class ExceptionTest extends TestCase
{
    // --- 3 Skenario Berhasil ---
    public function testSetNilaiValidBerhasil(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(88);

        $this->assertSame(88, $siswa->getNilai());
    }

    public function testTarikSaldoBerhasilMengurangiSaldo(): void
    {
        $rekening = new Rekening(100000.0);
        $sisa = $rekening->tarik(40000.0);

        $this->assertSame(60000.0, $sisa);
        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    public function testTarikHinggaSaldoNolBerhasil(): void
    {
        $rekening = new Rekening(50000.0);
        $rekening->tarik(50000.0);

        $this->assertSame(0.0, $rekening->getSaldo());
    }

    // --- 2 Skenario Melempar Exception ---
    public function testSetNilaiDiLuarBatasMelemparException(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa();
        $siswa->setNilai(150);
    }

    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(100000.0);
        $rekening->tarik(150000.0);
    }
}
