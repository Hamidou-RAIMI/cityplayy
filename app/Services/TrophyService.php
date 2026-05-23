<?php

namespace App\Services;

use App\Models\Trophy;
use App\Models\User;
use Carbon\Carbon;

class TrophyService
{
    /**
     * Vérifie et attribue les trophées à un utilisateur en fonction de son score pour une mairie spécifique.
     */
    public function checkAndAwardTrophies(User $user, int $totalScore, int $mairieId)
    {
        // Récupérer tous les trophées que l'utilisateur n'a pas encore pour cette mairie
        $earnedTrophyIds = $user->trophies()
            ->where('mairie_id', $mairieId)
            ->pluck('trophies.id')
            ->toArray();
        
        $eligibleTrophies = Trophy::where('mairie_id', $mairieId)
            ->whereNotIn('id', $earnedTrophyIds)
            ->where('min_points', '<=', $totalScore)
            ->get();

        foreach ($eligibleTrophies as $trophy) {
            $user->trophies()->attach($trophy->id, [
                'earned_at' => Carbon::now(),
            ]);
        }

        return $eligibleTrophies;
    }

    /**
     * Initialise les trophées par défaut dans la base de données.
     */
    public function seedDefaultTrophies()
    {
        $defaults = [
            [
                'title' => 'Explorateur Novice',
                'description' => 'Vos premiers pas dans l\'histoire de la ville.',
                'min_points' => 1000,
                'image_path' => 'images/trophies/bronze.png',
            ],
            [
                'title' => 'Citadin Averti',
                'description' => 'Vous connaissez les rues comme votre poche.',
                'min_points' => 3000,
                'image_path' => 'images/trophies/silver.png',
            ],
            [
                'title' => 'Gardien du Patrimoine',
                'description' => 'Le secret des monuments n\'a plus de limite pour vous.',
                'min_points' => 5000,
                'image_path' => 'images/trophies/gold.png',
            ],
            [
                'title' => 'Maître des Énigmes',
                'description' => 'L\'élite des challengers de CityPlay.',
                'min_points' => 8000,
                'image_path' => 'images/trophies/platinum.png',
            ],
            [
                'title' => 'Légende Urbaine',
                'description' => 'Le trophée ultime, réservé aux plus grands.',
                'min_points' => 10000,
                'image_path' => 'images/trophies/legend.png',
            ],
        ];

        foreach ($defaults as $data) {
            Trophy::updateOrCreate(['min_points' => $data['min_points']], $data);
        }
    }
}
