<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $recipes = [
                [
                    'name' => 'Rawon',
                    'slug' => 'rawon',
                    'origin' => 'Jawa Timur',
                    'description' => 'Rawon merupakan hidangan sup daging sapi khas Jawa Timur dengan kuah hitam yang berasal dari kluwek. Memiliki cita rasa gurih dan kaya rempah.',
                    'image' => 'rawon.jpg',
                    'prep_time' => 30,
                    'cook_time' => 120,
                    'servings' => 4,
                    'ingredients' => [
                        ['ingredient_name' => 'Daging sapi', 'quantity' => '500 gram'],
                        ['ingredient_name' => 'Kluwek', 'quantity' => '5 buah'],
                        ['ingredient_name' => 'Serai', 'quantity' => '2 batang'],
                        ['ingredient_name' => 'Daun jeruk', 'quantity' => '4 lembar'],
                        ['ingredient_name' => 'Bawang merah', 'quantity' => '8 siung'],
                        ['ingredient_name' => 'Bawang putih', 'quantity' => '5 siung'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Rebus daging sapi hingga empuk, kemudian potong sesuai selera.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan bawang merah, bawang putih, dan kluwek.'],
                        ['step_number' => 3, 'instruction' => 'Tumis bumbu halus bersama serai dan daun jeruk hingga harum.'],
                        ['step_number' => 4, 'instruction' => 'Masukkan bumbu ke dalam air rebusan daging.'],
                        ['step_number' => 5, 'instruction' => 'Masak hingga bumbu meresap dan sajikan selagi hangat.'],
                    ],
                ],

                [
                    'name' => 'Sate Maranggi',
                    'slug' => 'sate-maranggi',
                    'origin' => 'Jawa Barat',
                    'description' => 'Sate Maranggi merupakan makanan khas Purwakarta yang menggunakan daging sapi berbumbu rempah dan memiliki rasa manis gurih.',
                    'image' => 'sate-maranggi.jpg',
                    'prep_time' => 30,
                    'cook_time' => 30,
                    'servings' => 4,
                    'ingredients' => [
                        ['ingredient_name' => 'Daging sapi', 'quantity' => '500 gram'],
                        ['ingredient_name' => 'Bawang putih', 'quantity' => '4 siung'],
                        ['ingredient_name' => 'Ketumbar', 'quantity' => '1 sdt'],
                        ['ingredient_name' => 'Kecap manis', 'quantity' => '4 sdm'],
                        ['ingredient_name' => 'Gula merah', 'quantity' => '50 gram'],
                        ['ingredient_name' => 'Asam jawa', 'quantity' => '1 sdm'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Potong daging sapi berbentuk dadu.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan bawang putih dan ketumbar.'],
                        ['step_number' => 3, 'instruction' => 'Campurkan bumbu dengan kecap manis, gula merah, dan asam jawa.'],
                        ['step_number' => 4, 'instruction' => 'Marinasi daging selama minimal 30 menit.'],
                        ['step_number' => 5, 'instruction' => 'Tusuk daging dan bakar hingga matang.'],
                    ],
                ],

                [
                    'name' => 'Gado-Gado',
                    'slug' => 'gado-gado',
                    'origin' => 'Indonesia',
                    'description' => 'Gado-gado merupakan hidangan sayuran rebus khas Indonesia yang disajikan dengan saus kacang gurih dan pelengkap seperti tahu, tempe, serta telur.',
                    'image' => 'gado-gado.jpg',
                    'prep_time' => 20,
                    'cook_time' => 20,
                    'servings' => 4,
                    'ingredients' => [
                        ['ingredient_name' => 'Kangkung', 'quantity' => '1 ikat'],
                        ['ingredient_name' => 'Kacang panjang', 'quantity' => '100 gram'],
                        ['ingredient_name' => 'Tauge', 'quantity' => '100 gram'],
                        ['ingredient_name' => 'Tahu', 'quantity' => '2 buah'],
                        ['ingredient_name' => 'Tempe', 'quantity' => '100 gram'],
                        ['ingredient_name' => 'Kacang tanah', 'quantity' => '200 gram'],
                        ['ingredient_name' => 'Telur rebus', 'quantity' => '2 butir'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Cuci bersih seluruh sayuran.'],
                        ['step_number' => 2, 'instruction' => 'Rebus sayuran hingga matang, kemudian tiriskan.'],
                        ['step_number' => 3, 'instruction' => 'Goreng tahu dan tempe hingga kecokelatan.'],
                        ['step_number' => 4, 'instruction' => 'Haluskan kacang tanah bersama bumbu saus kacang.'],
                        ['step_number' => 5, 'instruction' => 'Tata sayuran, tahu, tempe, dan telur lalu siram dengan saus kacang.'],
                    ],
                ],

                [
                    'name' => 'Ikan Kuah Kuning',
                    'slug' => 'ikan-kuah-kuning',
                    'origin' => 'Maluku',
                    'description' => 'Ikan Kuah Kuning merupakan hidangan khas Maluku dengan kuah berbumbu kunyit yang memiliki cita rasa segar, gurih, dan sedikit asam.',
                    'image' => 'ikan-kuah-kuning.jpg',
                    'prep_time' => 20,
                    'cook_time' => 30,
                    'servings' => 4,
                    'ingredients' => [
                        ['ingredient_name' => 'Ikan segar', 'quantity' => '500 gram'],
                        ['ingredient_name' => 'Kunyit', 'quantity' => '3 cm'],
                        ['ingredient_name' => 'Bawang merah', 'quantity' => '6 siung'],
                        ['ingredient_name' => 'Bawang putih', 'quantity' => '3 siung'],
                        ['ingredient_name' => 'Serai', 'quantity' => '2 batang'],
                        ['ingredient_name' => 'Jeruk nipis', 'quantity' => '1 buah'],
                        ['ingredient_name' => 'Daun kemangi', 'quantity' => '1 ikat'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Bersihkan ikan dan lumuri dengan jeruk nipis.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan kunyit, bawang merah, dan bawang putih.'],
                        ['step_number' => 3, 'instruction' => 'Tumis bumbu halus bersama serai hingga harum.'],
                        ['step_number' => 4, 'instruction' => 'Tambahkan air dan masukkan ikan.'],
                        ['step_number' => 5, 'instruction' => 'Masak hingga ikan matang dan tambahkan daun kemangi.'],
                    ],
                ],

                [
                    'name' => 'Ayam Bakar Taliwang',
                    'slug' => 'ayam-bakar-taliwang',
                    'origin' => 'Nusa Tenggara Barat',
                    'description' => 'Ayam Bakar Taliwang merupakan kuliner khas Lombok yang terkenal dengan bumbu pedas berbahan cabai dan rempah pilihan.',
                    'image' => 'ayam-bakar-taliwang.jpg',
                    'prep_time' => 30,
                    'cook_time' => 45,
                    'servings' => 4,
                    'ingredients' => [
                        ['ingredient_name' => 'Ayam', 'quantity' => '1 ekor'],
                        ['ingredient_name' => 'Cabai merah', 'quantity' => '10 buah'],
                        ['ingredient_name' => 'Bawang merah', 'quantity' => '8 siung'],
                        ['ingredient_name' => 'Bawang putih', 'quantity' => '5 siung'],
                        ['ingredient_name' => 'Tomat', 'quantity' => '2 buah'],
                        ['ingredient_name' => 'Terasi', 'quantity' => '1 sdt'],
                        ['ingredient_name' => 'Gula merah', 'quantity' => '30 gram'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Bersihkan ayam dan belah bagian tengahnya.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan cabai, bawang merah, bawang putih, tomat, dan terasi.'],
                        ['step_number' => 3, 'instruction' => 'Tumis bumbu bersama gula merah hingga harum.'],
                        ['step_number' => 4, 'instruction' => 'Masak ayam bersama bumbu hingga bumbu meresap.'],
                        ['step_number' => 5, 'instruction' => 'Bakar ayam sambil diolesi sisa bumbu hingga matang.'],
                    ],
                ],

                [
                    'name' => 'Tongseng Sapi',
                    'slug' => 'tongseng-sapi',
                    'origin' => 'Jawa Tengah',
                    'description' => 'Tongseng Sapi merupakan hidangan berkuah santan dengan potongan daging sapi, kol, tomat, dan rempah yang menghasilkan rasa gurih manis.',
                    'image' => 'tongseng-sapi.jpg',
                    'prep_time' => 25,
                    'cook_time' => 60,
                    'servings' => 4,
                    'ingredients' => [
                        ['ingredient_name' => 'Daging sapi', 'quantity' => '500 gram'],
                        ['ingredient_name' => 'Santan', 'quantity' => '500 ml'],
                        ['ingredient_name' => 'Kol', 'quantity' => '150 gram'],
                        ['ingredient_name' => 'Tomat', 'quantity' => '2 buah'],
                        ['ingredient_name' => 'Bawang merah', 'quantity' => '6 siung'],
                        ['ingredient_name' => 'Bawang putih', 'quantity' => '4 siung'],
                        ['ingredient_name' => 'Kecap manis', 'quantity' => '3 sdm'],
                    ],
                    'steps' => [
                        ['step_number' => 1, 'instruction' => 'Potong daging sapi menjadi ukuran kecil.'],
                        ['step_number' => 2, 'instruction' => 'Haluskan bawang merah dan bawang putih.'],
                        ['step_number' => 3, 'instruction' => 'Tumis bumbu hingga harum kemudian masukkan daging.'],
                        ['step_number' => 4, 'instruction' => 'Tambahkan santan dan kecap manis, lalu masak hingga daging empuk.'],
                        ['step_number' => 5, 'instruction' => 'Masukkan kol dan tomat, masak sebentar lalu sajikan.'],
                    ],
                ],
            ];

            foreach ($recipes as $data) {

                $ingredients = $data['ingredients'];
                $steps = $data['steps'];

                unset($data['ingredients'], $data['steps']);

                $recipe = Recipe::updateOrCreate(
                    ['slug' => $data['slug']],
                    $data
                );

                $recipe->ingredients()->delete();
                $recipe->steps()->delete();

                $recipe->ingredients()->createMany($ingredients);
                $recipe->steps()->createMany($steps);
            }
        });
    }
}
