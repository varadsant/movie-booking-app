<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Seat;
use App\Models\Theater;

class SeatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seatNumbers = [
            'A1', 'A2', 'A3', 'A4', 'A5',
            'B1', 'B2', 'B3', 'B4', 'B5',
        ];

        $theaters = Theater::all();

        foreach ($theaters as $theater) {

            foreach ($seatNumbers as $seat) {

                Seat::create([
                    'theater_id' => $theater->id,
                    'seat_number' => $seat,
                ]);
            }
        }
    }
}
