<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'title'       => 'Pemahaman Mendalam Variabel dan Tipe Data',
                'description' => 'Materi komprehensif mengenai konsep variabel, alokasi memori, serta berbagai tipe data primitif dan referensi dalam bahasa pemrograman modern.',
                'content'     => '<h2>Konsep Dasar Variabel</h2><p>Variabel dalam pemrograman komputer adalah sebuah tempat di memori (storage location) yang dipasangkan dengan nama simbolik (identifier), yang berisi sebuah informasi atau nilai (value) yang diketahui atau belum diketahui. Variabel berfungsi sebagai penampung data yang nilainya dapat diubah-ubah selama program dijalankan.</p><h3>Deklarasi vs Inisialisasi</h3><p>Deklarasi adalah proses mendaftarkan variabel ke dalam memori komputer, sedangkan inisialisasi adalah proses memberikan nilai awal pada variabel tersebut.</p><h2>Tipe Data Primitif</h2><ul><li><strong>Integer (Bilangan Bulat):</strong> Tipe data yang merepresentasikan bilangan bulat tanpa komponen pecahan. Contoh: -10, 0, 42. Rentang nilai bergantung pada arsitektur sistem (misalnya 32-bit atau 64-bit).</li><li><strong>Float / Double (Bilangan Pecahan):</strong> Tipe data untuk bilangan desimal. Double memiliki presisi dua kali lipat dibandingkan Float, sehingga dapat menyimpan angka desimal yang jauh lebih detail.</li><li><strong>Boolean:</strong> Tipe data logika yang hanya memiliki dua kemungkinan nilai: <code>true</code> (benar) atau <code>false</code> (salah). Sangat krusial untuk percabangan/kondisi logika.</li><li><strong>Character (Char):</strong> Menyimpan sebuah karakter tunggal (seperti \'A\', \'1\', atau \'$\') menggunakan sistem encoding tertentu, biasanya ASCII atau Unicode.</li></ul><h2>Tipe Data Kompleks / Referensi</h2><p>Tipe data ini tidak menyimpan nilai secara langsung, melainkan menyimpan alamat (referensi) di mana data tersebut berada di dalam memori (biasanya di Heap).</p><ul><li><strong>String:</strong> Kumpulan (array) dari karakter yang membentuk teks. String biasanya memiliki metode bawaan untuk manipulasi teks (seperti memotong, menggabungkan, atau mencari kata).</li><li><strong>Array:</strong> Struktur data yang menyimpan kumpulan nilai dengan tipe data yang sama (atau berbeda dalam beberapa bahasa dinamis), diakses menggunakan indeks numerik.</li></ul>',
                'topic'       => 'variables_data_types',
                'difficulty_level' => 'rendah',
                'order'       => 1,
            ],
            [
                'title'       => 'Eksplorasi Operator: Aritmatika hingga Logika Bitwise',
                'description' => 'Mempelajari cara memanipulasi data menggunakan operator aritmatika, perbandingan, logika, *assignment*, hingga operator tingkat rendah seperti bitwise.',
                'content'     => '<h2>Operator Aritmatika</h2><p>Operator aritmatika melakukan operasi matematika dasar. Ini termasuk: Penambahan (+), Pengurangan (-), Perkalian (*), Pembagian (/), dan Modulus (%) yang menghasilkan sisa dari pembagian bilangan bulat.</p><h2>Operator Perbandingan (Relasional)</h2><p>Digunakan untuk membandingkan dua buah nilai. Evaluasi dari operator ini selalu menghasilkan nilai boolean (<code>true</code> atau <code>false</code>). Jenisnya meliputi: Sama dengan (==), Identik (===) yang juga mengecek tipe data, Tidak sama dengan (!=), Lebih besar (>), Lebih kecil (<), dan sebagainya.</p><h2>Operator Logika (Logical)</h2><p>Menggabungkan atau memanipulasi ekspresi boolean. Terdapat tiga operator utama: <strong>AND (&&)</strong> (hanya benar jika semua kondisi benar), <strong>OR (||)</strong> (benar jika minimal satu kondisi benar), dan <strong>NOT (!)</strong> (membalikkan nilai kebenaran).</p><h2>Operator Bitwise</h2><p>Bekerja pada tingkat bit (0 dan 1). Meskipun jarang digunakan pada pemrograman web sehari-hari, ini sangat penting di tingkat sistem, kompresi, atau kriptografi. Contohnya: Bitwise AND (&), Bitwise OR (|), XOR (^), dan operasi Shift (<<, >>).</p>',
                'topic'       => 'operators',
                'difficulty_level' => 'sedang',
                'order'       => 2,
            ],
            [
                'title'       => 'Percabangan Lanjut (Conditional Statements)',
                'description' => 'Bagaimana sebuah program membuat keputusan dinamis menggunakan if, else if, switch case, hingga ternary operators.',
                'content'     => '<h2>Anatomi Percabangan If-Else</h2><p>Pernyataan IF mengevaluasi sebuah kondisi (ekspresi boolean). Jika kondisi tersebut mengevaluasi ke <code>true</code>, blok kode di dalamnya akan dieksekusi. Jika <code>false</code>, program dapat beralih ke blok ELSE IF (jika ada) atau mengeksekusi blok ELSE sebagai jalan terakhir (default fallback).</p><h2>Kondisi Bersarang (Nested If)</h2><p>Terkadang, sebuah keputusan bergantung pada keputusan lainnya. Kondisi bersarang terjadi ketika ada pernyataan IF di dalam pernyataan IF lainnya. Hal ini meningkatkan kompleksitas logika dan memerlukan perhatian khusus terhadap indentasi (kerapian kode) agar tetap dapat dibaca (readable).</p><h2>Switch Case vs If-Else</h2><p>Switch Case digunakan untuk membandingkan satu variabel atau ekspresi dengan berbagai nilai konstan yang mungkin. Ini sering kali lebih efisien dan jauh lebih mudah dibaca dibandingkan deretan ELSE-IF yang sangat panjang. Kunci utama dalam Switch Case adalah penggunaan kata kunci <code>break</code> untuk mencegah <em>fall-through</em> (eksekusi melompat ke case di bawahnya tanpa henti).</p><h2>Ternary Operator (? :)</h2><p>Ternary operator adalah bentuk ringkas dari IF-ELSE tunggal. Sintaksnya adalah: <code>(kondisi) ? nilai_jika_benar : nilai_jika_salah</code>. Sangat berguna untuk memberikan nilai (assignment) secara langsung berdasarkan kondisi tertentu dalam satu baris kode.</p>',
                'topic'       => 'conditional_statements',
                'difficulty_level' => 'sedang',
                'order'       => 3,
            ],
            [
                'title'       => 'Struktur Perulangan (Loops) dan Interupsi Eksekusi',
                'description' => 'Mempelajari cara mengeksekusi blok kode berulang kali menggunakan For, While, Do-While, serta mengontrol alurnya dengan Break dan Continue.',
                'content'     => '<h2>Konsep Dasar Looping</h2><p>Perulangan atau iterasi memungkinkan kita untuk menjalankan blok kode yang sama berkali-kali selama kondisi tertentu terpenuhi, tanpa harus menulis ulang kode tersebut. Ini adalah fondasi dari otomatisasi dalam pemrograman.</p><h2>For Loop</h2><p>Digunakan ketika kita sudah mengetahui dengan pasti berapa kali perulangan harus dilakukan. Struktur For Loop terdiri dari tiga bagian utama yang ditulis dalam satu baris pengkondisian: <strong>Inisialisasi</strong> (nilai awal iterasi), <strong>Kondisi</strong> (syarat perulangan berlanjut), dan <strong>Increment/Decrement</strong> (perubahan nilai iterator di setiap akhir siklus).</p><h2>While dan Do-While</h2><p><strong>While Loop:</strong> Mengevaluasi kondisi terlebih dahulu sebelum mengeksekusi blok kode. Jika di awal kondisi sudah <code>false</code>, blok kode tidak akan dieksekusi sama sekali.</p><p><strong>Do-While Loop:</strong> Mengeksekusi blok kode minimal satu kali terlebih dahulu, baru kemudian mengevaluasi kondisi di akhir blok. Sangat berguna untuk situasi seperti meminta input dari pengguna setidaknya satu kali hingga input tersebut valid.</p><h2>Break dan Continue</h2><p><strong>Break:</strong> Secara paksa menghentikan seluruh perulangan seketika, dan program melanjutkan eksekusi di baris setelah blok perulangan.</p><p><strong>Continue:</strong> Hanya menghentikan iterasi/siklus yang sedang berjalan saat ini, dan langsung melompat ke siklus iterasi berikutnya (melewati kode tersisa di blok tersebut).</p>',
                'topic'       => 'loops',
                'difficulty_level' => 'tinggi',
                'order'       => 4,
            ]
        ];

        foreach ($materials as $material) {
            $material['slug'] = Str::slug($material['title']);
            $material['is_active'] = true;
            Material::create($material);
        }
    }
}
