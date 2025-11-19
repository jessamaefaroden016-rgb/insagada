<?php

namespace App\Http\Controllers;

use App\Models\TouristSpot;
use Illuminate\Http\Request;

class TouristSpotController extends Controller
{
    public function indexPaginated()
    {
        $spots = TouristSpot::latest()->paginate(12);
        return view('spots.index', compact('spots'));
    }

    public function index()
    {
        return TouristSpot::all();
    }
}