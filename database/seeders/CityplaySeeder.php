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
                'coordinates' => DB::raw("ST_GeomFromText('POINT(2.3925 6.3708)')"),
                'description' => 'Place Amazon, un point de repère populaire à Cotonou.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'environment_id' => $environmentId,
                'name' => 'Cité Ministérielle',
                'order' => 2,
                'coordinates' => DB::raw("ST_GeomFromText('POINT(2.3995 6.3692)')"),
                'description' => 'La Cité Ministérielle, centre administratif de la ville.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'environment_id' => $environmentId,
                'name' => 'Place Étoile Rouge',
                'order' => 3,
                'coordinates' => DB::raw("ST_GeomFromText('POINT(2.3954 6.3679)')"),
                'description' => 'La Place Étoile Rouge, un lieu emblématique de Cotonou.',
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
                'location_id' => $locationIds['Place Amazon'],
                'difficulty' => '1',
                'question_text' => 'Je suis au cœur de Cotonou et mon nom rappelle un grand fleuve. Qui suis-je ?',
                'question_image' => 'images/enigmas/amazon_1.jpg',
                'hint_text' => 'Pense à un marché connu pour ses couleurs.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Place Amazon'],
                'difficulty' => '2',
                'question_text' => 'Je fais face à la route principale et j’accueille des événements publics. Qui suis-je ?',
                'question_image' => 'images/enigmas/amazon_2.jpg',
                'hint_text' => 'Mon nom est partagé avec une grande forêt tropicale.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Place Amazon'],
                'difficulty' => '3',
                'question_text' => 'Je suis un symbole local connu pour mes vendeurs et ma vie nocturne. Qui suis-je ?',
                'question_image' => 'images/enigmas/amazon_3.jpg',
                'hint_text' => 'Mon nom évoque un fleuve célèbre et un marché animé.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Cité Ministérielle'],
                'difficulty' => 'enfant',
                'question_text' => 'Je suis un grand bâtiment où les décisions sont prises. Qui suis-je ?',
                'question_image' => 'images/enigmas/cite_enfant.jpg',
                'hint_text' => 'Pense aux ministères et aux bureaux officiels.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Cité Ministérielle'],
                'difficulty' => '1',
                'question_text' => 'Je suis entouré de jardins et de drapeaux. Qui suis-je ?',
                'question_image' => 'images/enigmas/cite_1.jpg',
                'hint_text' => 'Regarde les pays représentés par des drapeaux.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Cité Ministérielle'],
                'difficulty' => '2',
                'question_text' => 'Je rassemble les bureaux du gouvernement et les ministères. Qui suis-je ?',
                'question_image' => 'images/enigmas/cite_2.jpg',
                'hint_text' => 'C’est ici que les décisions nationales se prennent.',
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
            [
                'location_id' => $locationIds['Place Étoile Rouge'],
                'difficulty' => '1',
                'question_text' => 'Je suis une place où l’on se retrouve souvent en soirée. Qui suis-je ?',
                'question_image' => 'images/enigmas/etoile_1.jpg',
                'hint_text' => 'Mon nom contient une couleur et une étoile.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Place Étoile Rouge'],
                'difficulty' => '2',
                'question_text' => 'Je suis au centre d’un carrefour animé et j’attire les passants. Qui suis-je ?',
                'question_image' => 'images/enigmas/etoile_2.jpg',
                'hint_text' => 'Regarde le nom de la place et sa couleur.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_id' => $locationIds['Place Étoile Rouge'],
                'difficulty' => '3',
                'question_text' => 'Je suis une place historique connue pour mon symbole rouge et mon emplacement central. Qui suis-je ?',
                'question_image' => 'images/enigmas/etoile_3.jpg',
                'hint_text' => 'C’est un lieu de rencontre célèbre.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
