<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $materialVar = Material::where('topic', 'variables_data_types')->first();
        $materialOp = Material::where('topic', 'operators')->first();
        $materialCond = Material::where('topic', 'conditional_statements')->first();
        $materialLoop = Material::where('topic', 'loops')->first();

        // 1. Kuis Variabel (10 Soal Singkat)
        if ($materialVar) {
            $quiz1 = Quiz::create([
                'material_id'      => $materialVar->id,
                'title'            => 'Kuis Dasar: Variabel & Tipe Data',
                'description'      => 'Kuis ini berisi 10 soal dasar untuk menguji pemahaman Anda tentang variabel dan tipe data.',
                'duration_minutes' => 15,
                'passing_score'    => 70,
                'is_active'        => true,
            ]);

            $q1 = [
                ['Apa tipe data untuk angka bulat?', 'Integer', ['String', 'Float', 'Integer', 'Boolean'], 'C'],
                ['Tipe data logika bernilai True/False disebut?', 'Boolean', ['Boolean', 'Char', 'Array', 'String'], 'A'],
                ['Kata kunci untuk membuat variabel konstanta adalah?', 'const', ['var', 'let', 'const', 'int'], 'C'],
                ['Tipe data untuk menyimpan teks adalah?', 'String', ['Integer', 'String', 'Double', 'Boolean'], 'B'],
                ['Manakah penamaan variabel yang SALAH?', '1nama', ['nama1', '_nama', 'nama_satu', '1nama'], 'D'],
                ['Apa tipe data dari nilai 3.14?', 'Float', ['Integer', 'String', 'Float', 'Boolean'], 'C'],
                ['Tempat menyimpan banyak data dalam satu variabel disebut?', 'Array', ['Object', 'String', 'Array', 'Char'], 'C'],
                ['Simbol untuk mengakhiri statement pada PHP/C++ adalah?', 'Titik Koma (;)', ['Titik (.)', 'Koma (,)', 'Titik Koma (;)', 'Titik Dua (:)'], 'C'],
                ['Tipe data Char menyimpan berapa karakter?', 'Satu', ['Satu', 'Dua', 'Sepuluh', 'Tak Terbatas'], 'A'],
                ['Apa hasil dari "1" + "1" dalam String?', '"11"', ['2', '"2"', '"11"', 'Error'], 'C'],
            ];

            $this->seedQuestions($quiz1->id, $q1);
        }

        // 2. Kuis Operator (10 Soal Singkat)
        if ($materialOp) {
            $quiz2 = Quiz::create([
                'material_id'      => $materialOp->id,
                'title'            => 'Kuis Dasar: Operator Pemrograman',
                'description'      => 'Kuis ini berisi 10 soal dasar mengenai operator aritmatika dan logika.',
                'duration_minutes' => 15,
                'passing_score'    => 70,
                'is_active'        => true,
            ]);

            $q2 = [
                ['Operator untuk penjumlahan adalah?', '+', ['-', '*', '/', '+'], 'D'],
                ['Hasil dari 10 % 3 adalah?', '1', ['1', '3', '0', '10'], 'A'],
                ['Operator logika AND dilambangkan dengan?', '&&', ['||', '&&', '!', '=='], 'B'],
                ['Operator untuk membandingkan kesamaan nilai saja adalah?', '==', ['=', '===', '==', '!='], 'C'],
                ['Berapa hasil dari 5 * 2 + 3?', '13', ['25', '13', '10', '15'], 'B'],
                ['Operator logika NOT dilambangkan dengan?', '!', ['&&', '||', '!', '!='], 'C'],
                ['Simbol increment (tambah 1) adalah?', '++', ['+=', '+', '++', '--'], 'C'],
                ['Operator logika OR dilambangkan dengan?', '||', ['&&', '||', '!', '=='], 'B'],
                ['Jika True && False, maka hasilnya?', 'False', ['True', 'False', 'Error', 'Null'], 'B'],
                ['Jika True || False, maka hasilnya?', 'True', ['True', 'False', 'Error', 'Null'], 'A'],
            ];

            $this->seedQuestions($quiz2->id, $q2);
        }

        // 3. Kuis Percabangan (10 Soal Singkat)
        if ($materialCond) {
            $quiz3 = Quiz::create([
                'material_id'      => $materialCond->id,
                'title'            => 'Kuis Dasar: Percabangan (If-Else)',
                'description'      => 'Kuis ini berisi 10 soal dasar tentang logika percabangan.',
                'duration_minutes' => 15,
                'passing_score'    => 70,
                'is_active'        => true,
            ]);

            $q3 = [
                ['Pernyataan untuk mengecek kondisi dasar adalah?', 'If', ['For', 'If', 'While', 'Switch'], 'B'],
                ['Jika kondisi IF salah, blok apa yang dieksekusi?', 'Else', ['If', 'Switch', 'Else', 'Break'], 'C'],
                ['Kondisi alternatif di bawah IF disebut?', 'Else If', ['Else', 'Else If', 'Case', 'Default'], 'B'],
                ['Alternatif untuk If-Else yang panjang untuk 1 variabel adalah?', 'Switch Case', ['For Loop', 'Do While', 'Switch Case', 'Array'], 'C'],
                ['Apa keyword untuk keluar dari sebuah Case di Switch?', 'Break', ['Continue', 'Stop', 'Exit', 'Break'], 'D'],
                ['Kondisi default di Switch Case dinamakan?', 'Default', ['Else', 'Default', 'Case', 'Break'], 'B'],
                ['Format ringkas If-Else dalam 1 baris disebut?', 'Ternary Operator', ['Binary Operator', 'Unary', 'Ternary Operator', 'Switch'], 'C'],
                ['Simbol untuk Ternary Operator adalah?', '? :', ['? :', '&&', '||', '=='], 'A'],
                ['Jika (5 > 3) maka hasilnya?', 'True', ['True', 'False', '5', '3'], 'A'],
                ['Percabangan di dalam percabangan disebut?', 'Nested If', ['Switch', 'Else If', 'Nested If', 'Looping'], 'C'],
            ];

            $this->seedQuestions($quiz3->id, $q3);
        }

        // 4. Kuis Perulangan (10 Soal Singkat)
        if ($materialLoop) {
            $quiz4 = Quiz::create([
                'material_id'      => $materialLoop->id,
                'title'            => 'Kuis Dasar: Perulangan (Loops)',
                'description'      => 'Kuis ini berisi 10 soal dasar tentang perulangan / looping.',
                'duration_minutes' => 15,
                'passing_score'    => 70,
                'is_active'        => true,
            ]);

            $q4 = [
                ['Perulangan yang mengecek kondisi di awal disebut?', 'While', ['Do-While', 'While', 'If', 'Switch'], 'B'],
                ['Perulangan yang pasti jalan minimal 1 kali adalah?', 'Do-While', ['For', 'While', 'Do-While', 'Foreach'], 'C'],
                ['Perulangan yang memiliki inisialisasi, kondisi, dan increment sebaris adalah?', 'For', ['While', 'Do-While', 'For', 'If'], 'C'],
                ['Keyword untuk melewati 1 putaran perulangan adalah?', 'Continue', ['Break', 'Continue', 'Pass', 'Skip'], 'B'],
                ['Keyword untuk menghentikan perulangan sepenuhnya adalah?', 'Break', ['Stop', 'Exit', 'Break', 'Continue'], 'C'],
                ['Perulangan terus-menerus tanpa henti disebut?', 'Infinite Loop', ['Dead Loop', 'Infinite Loop', 'Forever Loop', 'Error Loop'], 'B'],
                ['Apa syarat agar While loop bisa berhenti?', 'Kondisi bernilai False', ['Kondisi bernilai True', 'Kondisi bernilai False', 'Ada Else', 'Error'], 'B'],
                ['Bagian i++ pada For Loop disebut?', 'Increment', ['Inisialisasi', 'Kondisi', 'Increment', 'Deklarasi'], 'C'],
                ['Perulangan yang biasa digunakan untuk mencetak isi Array adalah?', 'Foreach', ['For', 'Foreach', 'While', 'Do-While'], 'B'],
                ['Jika for(i=0; i<5; i++), berapa kali loop berjalan?', '5 Kali', ['4 Kali', '5 Kali', '6 Kali', 'Tidak Berjalan'], 'B'],
            ];

            $this->seedQuestions($quiz4->id, $q4);
        }
    }

    private function seedQuestions($quizId, $questionsArray)
    {
        $order = 1;
        foreach ($questionsArray as $q) {
            $question = Question::create([
                'quiz_id'            => $quizId,
                'question_text'      => $q[0],
                'correct_option_key' => $q[3],
                'explanation'        => 'Jawaban yang tepat adalah: ' . $q[1],
                'order'              => $order++,
            ]);

            $keys = ['A', 'B', 'C', 'D'];
            foreach ($q[2] as $index => $optText) {
                Option::create([
                    'question_id' => $question->id,
                    'option_key'  => $keys[$index],
                    'option_text' => $optText,
                ]);
            }
        }
    }
}
