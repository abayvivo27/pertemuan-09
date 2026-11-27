<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\SaldoTidakCukupException;
use InvalidArgumentException;

class Rekening
{
    public function __construct(
        private float $saldo = 0.0,
    ) {
        if ($saldo < 0) {
            throw new InvalidArgumentException('Saldo awal tidak boleh negatif.');
        }
    }

    /**
     * @throws SaldoTidakCukupException
     */
    public function tarik(float $jumlah): float
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah penarikan harus lebih dari 0.');
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo tidak mencukupi ({$this->saldo}) untuk penarikan {$jumlah}."
            );
        }

        $this->saldo -= $jumlah;

        return $this->saldo;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}
