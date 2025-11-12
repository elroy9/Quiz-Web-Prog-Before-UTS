<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Writer;
use App\Models\Article;
use Faker\Factory as Faker;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      
        $faker = Faker::create();

        // ambil semua writer
        $writers = Writer::all();

        // tiap writer punya 3 artikel
        foreach ($writers as $writer) {
            for ($i = 0; $i < 3; $i++) {
                Article::create([
                    'title' => $faker->sentence(4), // judul 4 kata
                    'category' => $faker->randomElement(['Data Science', 'Network Security']),
                    'date' => $faker->date(),
                    'image' => 'article' . $i . '.jpg',
                    'content' => $faker->paragraph(5), // 5 paragraf isi
                    'writer_id' => $writer->id,
                ]);
            }
        }

    }
}
