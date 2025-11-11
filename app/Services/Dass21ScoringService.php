<?php

namespace App\Services;

class Dass21ScoringService
{
    // mapping nomor item ke kategori
    protected array $depresi = [3, 5, 10, 13, 16, 17, 21];
    protected array $kecemasan = [2, 4, 7, 9, 15, 19, 20];
    protected array $stres = [1, 6, 8, 11, 12, 14, 18];

    public function calculate(array $answers)
    {
        $depresi = $this->sum($answers, $this->depresi) * 2;
        $kecemasan = $this->sum($answers, $this->kecemasan) * 2;
        $stres = $this->sum($answers, $this->stres) * 2;

        return [
            'depresi' => [
                'score' => $depresi,
                'kategori' => $this->kategoriDepresi($depresi),
            ],
            'kecemasan' => [
                'score' => $kecemasan,
                'kategori' => $this->kategoriKecemasan($kecemasan),
            ],
            'stres' => [
                'score' => $stres,
                'kategori' => $this->kategoriStres($stres),
            ],
        ];
    }

    private function sum($answers, $keys)
    {
        return collect($keys)->sum(fn($num) => $answers[$num] ?? 0);
    }

    private function kategoriDepresi($score)
    {
        return match (true) {
            $score <= 9 => 'Normal',
            $score <= 13 => 'Ringan',
            $score <= 20 => 'Sedang',
            $score <= 27 => 'Berat',
            default => 'Sangat Berat',
        };
    }

    private function kategoriKecemasan($score)
    {
        return match (true) {
            $score <= 7 => 'Normal',
            $score <= 9 => 'Ringan',
            $score <= 14 => 'Sedang',
            $score <= 19 => 'Berat',
            default => 'Sangat Berat',
        };
    }

    private function kategoriStres($score)
    {
        return match (true) {
            $score <= 14 => 'Normal',
            $score <= 18 => 'Ringan',
            $score <= 25 => 'Sedang',
            $score <= 33 => 'Berat',
            default => 'Sangat Berat',
        };
    }
}
