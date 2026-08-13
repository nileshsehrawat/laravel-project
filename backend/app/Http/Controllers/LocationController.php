<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        return Location::with('weather')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $location = Location::create($data);

        return response()->json($location, 201);
    }

    public function show($id)
    {
        $location = Location::findOrFail($id);

        return $location->load('weather');
    }

    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'latitude' => 'sometimes|required|numeric',
            'longitude' => 'sometimes|required|numeric',
        ]);

        $location->update($data);

        return $location->fresh()->load('weather');
    }

    public function destroy($id)
    {
        $location = Location::findOrFail($id);

        $location->delete();

        return response()->json([ 'message' => 'Location deleted successfully', ]);
    }
}
