<?php

namespace App\Http\Controllers;

use App\Models\TouristSpot;
use Illuminate\Http\Request;

class TouristSpotController extends Controller
{
    public function index()
    {
        $spots = TouristSpot::all();
        return view('tourist_spots.index', compact('spots'));
    }

    public function create()
    {
        return view('tourist_spots.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        TouristSpot::create($request->all());

        return redirect()->route('tourist_spots.index')->with('success', 'Tourist spot added!');
    }

    public function edit(TouristSpot $tourist_spot)
    {
        return view('tourist_spots.edit', compact('tourist_spot'));
    }

    public function update(Request $request, TouristSpot $tourist_spot)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);

        $tourist_spot->update($request->all());

        return redirect()->route('tourist_spots.index')->with('success', 'Tourist spot updated!');
    }

    public function destroy(TouristSpot $tourist_spot)
    {
        $tourist_spot->delete();

        return redirect()->route('tourist_spots.index')->with('success', 'Tourist spot deleted!');
    }
}