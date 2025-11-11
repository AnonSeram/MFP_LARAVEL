<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;
use App\Models\Question;

class Dass21Seeder extends Seeder
{
    public function run(): void
    {
        // Buat template utama
        $template = Template::create([
            'name' => 'DASS-21',
            'description' => 'Skala DASS-21 Bahasa Indonesia untuk mengukur tingkat depresi, kecemasan, dan stres.'
        ]);

        // Daftar 21 item DASS-21 beserta kategorinya
        // D = Depresi, K = Kecemasan, S = Stres
        $items = [
            1  => ['Saya sulit untuk bersitirahat', 'S'],
            2  => ['Saya menyadari mulut saya kering', 'K'],
            3  => ['Saya tidak dapat melihat hal-hal positif dari hidup saya', 'D'],
            4  => ['Saya mengalami kesulitan bernapas (misalnya napas cepat tanpa aktivitas fisik)', 'K'],
            5  => ['Saya merasa sulit untuk berkonsentrasi pada apa pun', 'S'],
            6  => ['Saya merasa gugup', 'K'],
            7  => ['Saya merasa tidak berharga', 'D'],
            8  => ['Saya merasa mudah tersinggung', 'S'],
            9  => ['Saya menyadari bahwa jantung saya berdetak cepat tanpa alasan jelas', 'K'],
            10 => ['Saya merasa takut tanpa alasan yang jelas', 'K'],
            11 => ['Saya merasa bahwa hidup saya tidak berarti', 'D'],
            12 => ['Saya merasa kesal karena hal-hal kecil', 'S'],
            13 => ['Saya sulit untuk menikmati hal-hal yang saya lakukan', 'D'],
            14 => ['Saya merasa gemetar (misalnya tangan)', 'K'],
            15 => ['Saya merasa sulit untuk tenang', 'S'],
            16 => ['Saya merasa sedih dan tertekan', 'D'],
            17 => ['Saya merasa bahwa saya terlalu mudah panik', 'K'],
            18 => ['Saya merasa tidak sabar dalam menghadapi gangguan kecil', 'S'],
            19 => ['Saya merasa kehilangan minat terhadap banyak hal', 'D'],
            20 => ['Saya merasa gugup dan cemas tanpa alasan yang jelas', 'K'],
            21 => ['Saya merasa mudah tegang', 'S'],
        ];

        // Masukkan semua pertanyaan ke tabel 'questions'
        foreach ($items as $num => $data) {
            Question::create([
                'template_id' => $template->id,
                'item_number' => $num,
                'text' => $data[0],
                'category' => $data[1],
                'type' => 'linear',
            ]);
        }
    }
}
