<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class CityDashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Mairie/Dashboard');
    }

    public function showPasswordChangeForm()
    {
        return Inertia::render('Mairie/PasswordChange');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->password_changed = true;
        $user->save();

        return redirect()->route('mairie.dashboard');
    }
}
