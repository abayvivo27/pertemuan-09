<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\NilaiTidakValidException;

class Siswa
{
    private int $nilai = 0;

    /**
     * @throws NilaiTidakValidException
     */
    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException("Nilai {$nilai} berada di luar rentang 0-100.");
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
