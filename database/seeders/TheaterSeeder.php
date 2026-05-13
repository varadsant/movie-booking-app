<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Theater;

class TheaterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Theater::create([
            'name' => 'Theater 1',
            'location' => 'First Floor'
        ]);

        Theater::create([
            'name' => 'Theater 2',
            'location' => 'Second Floor'
        ]);

    }
}
