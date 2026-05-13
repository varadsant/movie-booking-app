<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Show;

class ShowController extends Controller
{
    public function index()
    {
        // $shows = Show::all();

        $shows = Show::with('movie', 'theater')->get();

        return response()->json([
            'status' => true,
            'data' => $shows
        ]);
    }

    public function show(int $id){

        $show = Show::with('movie', 'theater', 'bookings.seat')->find($id);

        if (!$show) {
            return response()->json([
                'status' => false,
                'message' => 'Show not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $show
        ]);
    }

    public function seats(int $id){
        $show = Show::with(['theater.seats', 'bookings.seat'])->find($id);

        if(!$show) {
            return response()->json([
                'status' => false,
                'message' => 'Show not found'
            ], 404);
        }

        $allSeats = $show->theater->seats;
        $bookedSeatsIds = $show->bookings->pluck('seat_id')->toArray();

        $bookedSeats = $allSeats->whereIn('id', $bookedSeatsIds);
        $availableSeats = $allSeats->whereNotIn('id', $bookedSeatsIds);

        return response()->json([

            'status' => true,
            'show_id' => $show->id,
            'movie' => $show->movie->title,
            'theater' => $show->theater->name,
            'show_time' => $show->show_time,
            'available_seats' => $availableSeats->values(),
            'booked_seats' => $bookedSeats->values()
        ]);

    }
}
