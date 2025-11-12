<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Writer;
use Faker\Factory as Faker;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $faker = Faker::create('id_ID');

        // buat 5 writer dummy
        for ($i = 0; $i < 5; $i++) {
            Writer::create([
                'name' => $faker->name(),
                'image' => 'writer' . $i . '.jpg', // kamu bisa ganti pakai storage nanti
                'description' => $faker->sentence(10), // deskripsi pendek 10 kata
            ]);
        }
    }
}
