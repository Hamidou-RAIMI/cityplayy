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
        // 1. Super Admin
        $superAdmin = User::forceCreate([
            'name' => 'Super Admin Florence',
            'email' => 'florenceaveolideha@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'password_changed' => true,
        ]);

        // 2. Mairie
        $mairie = User::forceCreate([
            'name' => 'Cotonou',
            'email' => 'billionstravel0@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'mairie',
            'password_changed' => false,
        ]);

        // 3. Joueurs (2 comptes)
        $playerEmails = [
            'hamraimi05@gmail.com' => 'Joueur Hamraimi',
            'floreaveoli@gmail.com' => 'Joueur Flore',
        ];

        $players = [];
        foreach ($playerEmails as $email => $name) {
            $players[] = User::forceCreate([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'joueur',
                'password_changed' => false,
            ]);
        }

        // 4. Environnement (ville) associé à la mairie
        $environmentId = DB::table('environments')->insertGetId([
            'name' => 'Cotonou',
            'data_retention_days' => 30,
            'conclusion_message' => 'Félicitations ! Vous avez terminé le parcours de Cotonou !',
            'mairie_id' => $mairie->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Lieux pour l'environnement
        DB::table('locations')->insert([
            [
                'environment_id' => $environmentId,
                'name' => 'Dame de Fer',
                'order' => 1,
                'location' => DB::raw("ST_GeomFromText('POINT(2.3925 6.3708)', 4326)"),
                'description' => 'Dame de Fer, un point de repère populaire à Cotonou.',
                'history' => 'La statue de l\'Amazone à Cotonou est un monument érigé en hommage aux guerrières du Dahomey, symbole de courage, de bravoure et de patriotisme féminin béninois.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'environment_id' => $environmentId,
                'name' => 'La réunion des services publics',
                'order' => 2,
                'location' => DB::raw("ST_GeomFromText('POINT(2.3995 6.3692)', 4326)"),
                'description' => 'La réunion des services publics, centre administratif de la ville.',
                'history' => 'La Cité Ministérielle de Cotonou regroupe les principaux ministères et institutions du Bénin, bâtie pour centraliser la gouvernance administrative moderne du pays.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'environment_id' => $environmentId,
                'name' => 'La start en Rouge',
                'order' => 3,
                'location' => DB::raw("ST_GeomFromText('POINT(2.3954 6.3679)', 4326)"),
                'description' => 'La start en Rouge, un lieu emblématique de Cotonou, qui habite le centre de la ville.',
                'history' => 'La place de l\'Étoile Rouge est un monument historique circulaire marquant la période révolutionnaire marxiste-léniniste du Bénin sous le régime de Mathieu Kérékou.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6. Énigmes pour chaque lieu
        $locationIds = DB::table('locations')
            ->where('environment_id', $environmentId)
            ->pluck('id', 'name');

        DB::table('enigmas')->insert([
            [
                'location_id' => $locationIds['Dame de Fer'],
                'difficulty' => 'enfant',
                'question_text' => 'Je suis une grande place animée, pleine de couleurs et de monde. Qui suis-je ?',
                'question_image' => '/images/enigmas/default.jpg',
                'hint_text' => 'Regarde les stands et les passants qui se promènent.',
                'hints' => json_encode(['Regarde les couleurs', 'C\'est un lieu animé']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['La réunion des services publics'],
                'difficulty' => '3',
                'question_text' => 'Mon architecture est officielle et imposante, et j’abrite des responsables du pays. Qui suis-je ?',
                'question_image' => '/images/enigmas/default.jpg',
                'hint_text' => 'Cherche le siège des ministères.',
                'hints' => json_encode(['Architecture officielle', 'Responsables du pays']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['La start en Rouge'],
                'difficulty' => 'enfant',
                'question_text' => 'Je suis une place avec une étoile et de belles devantures. Qui suis-je ?',
                'question_image' => '/images/enigmas/default.jpg',
                'hint_text' => 'Pense à une célèbre étoile rouge.',
                'hints' => json_encode(['Une étoile', 'Belles devantures']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
