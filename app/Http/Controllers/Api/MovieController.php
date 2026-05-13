<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;

class MovieController extends Controller
{
    public function index()
    {
        // $movies = Movie::all();

        $movies = Movie::with('shows.theater')->get();

        return response()->json([
            'status' => true,
            'data' => $movies
        ]);
    }

    public function show(int $id)
    {
        // $movie = Movie::find($id);
        $movie = Movie::with('shows.theater')->find($id);

        if (!$movie) {
            return response()->json([
                'status' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $movie
        ]);
    }
}