<?php

namespace App\Http\Controllers;
use App\Models\Weather;

class WeatherController extends Controller
{
    public function index()
    {
        return Weather::with('location')->get();
    }

    public function show($locationId)
    {
        return Weather::where('location_id', $locationId)->with('location')->latest('updated_at')->firstOrFail();
    }
}
