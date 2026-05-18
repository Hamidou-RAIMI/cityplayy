<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class MairieController extends Controller
{
    public function dashboard()
    {
        return Inertia::render('Mairie/Dashboard');
    }

    public function locations()
    {
        return Inertia::render('Mairie/Locations');
    }

    public function enigmas()
    {
        return Inertia::render('Mairie/Enigmas');
    }

    public function games()
    {
        return Inertia::render('Mairie/Games');
    }

    public function teams()
    {
        return Inertia::render('Mairie/Teams');
    }

    public function events()
    {
        return Inertia::render('Mairie/Events');
    }

    public function analytics()
    {
        return Inertia::render('Mairie/Analytics');
    }

    public function reports()
    {
        return Inertia::render('Mairie/Reports');
    }

    public function settings()
    {
        return Inertia::render('Mairie/Settings');
    }
}
