<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function index()
    {
        $environments = Environment::with('mairie')->get();
        
        return Inertia::render('Public/Index', [
            'environments' => $environments,
        ]);
    }

    public function showCity($id)
    {
        $environment = Environment::with('mairie', 'locations.enigmas')->findOrFail($id);
        
        return Inertia::render('Public/CityShow', [
            'environment' => $environment,
        ]);
    }
}
