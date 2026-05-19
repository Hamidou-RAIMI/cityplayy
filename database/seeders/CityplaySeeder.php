<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CityplaySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $superAdmin = User::forceCreate([
            'name' => 'Super Admin',
            'email' => 'admin@cityplay.test',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'password_changed' => true,
        ]);

        $mairie = User::forceCreate([
            'name' => 'Mairie de Cotonou',
            'email' => 'mairie@cityplay.test',
            'password' => Hash::make('password'),
            'role' => 'mairie',
            'password_changed' => true,
        ]);

        $players = User::factory()->count(5)->create();

        $players->each(function (User $player) {
            $player->forceFill([
                'role' => 'joueur',
                'password_changed' => false,
            ])->save();
        });

        $environmentId = DB::table('environments')->insertGetId([
            'name' => 'Cotonou',
            'data_retention_days' => 30,
            'conclusion_message' => 'Bienvenue à Cotonou !',
            'mairie_id' => $mairie->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
 
       DB::table('locations')->insert([
    [
        'environment_id' => $environmentId,
        'name' => 'Place Amazon',
        'order' => 1,
        'location' => DB::raw("ST_GeomFromText('POINT(2.3925 6.3708)', 4326)"),
        'description' => 'Place Amazon, un point de repère populaire à Cotonou.',
        'history' => 'La statue de l\'Amazone à Cotonou est un monument érigé en hommage aux guerrières du Dahomey, symbole de courage, de bravoure et de patriotisme féminin béninois.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'environment_id' => $environmentId,
        'name' => 'Cité Ministérielle',
        'order' => 2,
        'location' => DB::raw("ST_GeomFromText('POINT(2.3995 6.3692)', 4326)"),
        'description' => 'La Cité Ministérielle, centre administratif de la ville.',
        'history' => 'La Cité Ministérielle de Cotonou regroupe les principaux ministères et institutions du Bénin, bâtie pour centraliser la gouvernance administrative moderne du pays.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'environment_id' => $environmentId,
        'name' => 'Place Étoile Rouge',
        'order' => 3,
        'location' => DB::raw("ST_GeomFromText('POINT(2.3954 6.3679)', 4326)"),
        'description' => 'La Place Étoile Rouge, un lieu emblématique de Cotonou.',
        'history' => 'La place de l\'Étoile Rouge est un monument historique circulaire marquant la période révolutionnaire marxiste-léniniste du Bénin sous le régime de Mathieu Kérékou.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
 
        $locationIds = DB::table('locations')
            ->where('environment_id', $environmentId)
            ->pluck('id', 'name');

        DB::table('enigmas')->insert([
            [
                'location_id' => $locationIds['Place Amazon'],
                'difficulty' => 'enfant',
                'question_text' => 'Je suis une grande place animée, pleine de couleurs et de monde. Qui suis-je ?',
                'question_image' => 'images/enigmas/amazon_enfant.jpg',
                'hint_text' => 'Regarde les stands et les passants qui se promènent.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
         
  [
                'location_id' => $locationIds['Cité Ministérielle'],
                'difficulty' => '3',
                'question_text' => 'Mon architecture est officielle et imposante, et j’abrite des responsables du pays. Qui suis-je ?',
                'question_image' => 'images/enigmas/cite_3.jpg',
                'hint_text' => 'Cherche le siège des ministères.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Place Étoile Rouge'],
                'difficulty' => 'enfant',
                'question_text' => 'Je suis une place avec une étoile et de belles devantures. Qui suis-je ?',
                'question_image' => 'images/enigmas/etoile_enfant.jpg',
                'hint_text' => 'Pense à une célèbre étoile rouge.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
     
        ]);
    }
}
