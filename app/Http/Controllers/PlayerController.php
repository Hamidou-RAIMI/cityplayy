<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PlayerController extends Controller
{
    public function home()
    {
        return Inertia::render('Player/Home');
    }

    public function map()
    {
        return Inertia::render('Player/Map');
    }

    public function enigmas()
    {
        return Inertia::render('Player/Enigmas');
    }

    public function team()
    {
        return Inertia::render('Player/Team');
    }

    public function ranking()
    {
        return Inertia::render('Player/Ranking');
    }

    public function notifications()
    {
        return Inertia::render('Player/Notifications');
    }

    public function profile()
    {
        return Inertia::render('Player/Profile');
    }
}
