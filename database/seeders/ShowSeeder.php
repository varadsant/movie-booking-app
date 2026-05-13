<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Movie;
use App\Models\Theater;
use App\Models\Show;

class ShowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movie = Movie::all();
        $theater = Theater::all();

        foreach($movie as $m) {
            foreach($theater as $t) {
                Show::create([
                    'movie_id' => $m->id,
                    'theater_id' => $t->id,
                    'show_time' => now()->addDays(rand(1, 30))->addHours(rand(1, 12)),
                    'price' => rand(8, 15)
                ]);
            }
        }
    }
}
