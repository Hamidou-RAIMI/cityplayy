<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Trophy;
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
        $superAdmin = User::updateOrCreate(
            ['email' => 'florenceaveolideha@gmail.com'],
            [
                'name' => 'Super Admin Florence',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'password_changed' => true,
            ]
        );

        // 2. Mairies
        $mairieCotonou = User::updateOrCreate(
            ['email' => 'billionstravel0@gmail.com'],
            [
                'name' => 'Cotonou',
                'password' => Hash::make('password'),
                'role' => 'mairie',
                'password_changed' => false,
            ]
        );

        // 3. Joueurs
        $playerEmails = [
            'hamraimi05@gmail.com' => 'Joueur Hamraimi',
            'floreaveoli@gmail.com' => 'Joueur Flore',
        ];

        foreach ($playerEmails as $email => $name) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => 'joueur',
                    'password_changed' => false,
                ]
            );
        }

        // 4. Environnements
        $environments = [
            [
                'name' => 'Cotonou',
                'data_retention_days' => 30,
                'conclusion_message' => 'Cotonou est une grande ville portuaire située sur la côte sud du Bénin, en Afrique de l\'Ouest. À l\'extrémité est du boulevard central Saint-Michel se trouve le vaste marché Dantokpa, où sont vendus des objets religieux et des épices aux côtés d\'objets du quotidien. Au sud-ouest, la cathédrale de Cotonou du XIXe siècle possède une façade originale aux rayures rouges et blanches.',
                'image_path' => 'environments/X7qvBpyHUUYO3jnEdtcsv8bTcNR1u3pb7wwOwVjs.webp',
                'mairie_email' => 'billionstravel0@gmail.com',
            ],
        ];

        $envMap = [];
        foreach ($environments as $env) {
            $mairie = User::where('email', $env['mairie_email'])->first();
            $id = DB::table('environments')->updateOrInsert(
                ['name' => $env['name']],
                [
                    'data_retention_days' => $env['data_retention_days'],
                    'conclusion_message' => $env['conclusion_message'],
                    'image_path' => $env['image_path'],
                    'mairie_id' => $mairie->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $envMap[$env['name']] = DB::table('environments')->where('name', $env['name'])->value('id');
        }

        // 5. Lieux
        $locations = [
            [
                'env_name' => 'Cotonou',
                'name' => 'Dame de Fer',
                'order' => 1,
                'description' => 'Dame de Fer, un point de repère populaire à Cotonou.',
                'history' => 'La statue de l\'Amazone à Cotonou est un monument érigé en hommage aux guerrières du Dahomey, symbole de courage, de bravoure et de patriotisme féminin béninois.',
                'image_path' => null,
                'location' => "ST_GeomFromText('POINT(2.3925 6.3708)', 4326)",
            ],
            [
                'env_name' => 'Cotonou',
                'name' => 'La réunion des services publics',
                'order' => 2,
                'description' => 'La réunion des services publics, centre administratif de la ville.',
                'history' => 'La Cité Ministérielle de Cotonou regroupe les principaux ministères et institutions du Bénin, bâtie pour centraliser la gouvernance administrative moderne du pays.',
                'image_path' => null,
                'location' => "ST_GeomFromText('POINT(2.3995 6.3692)', 4326)",
            ],
            [
                'env_name' => 'Cotonou',
                'name' => 'La start en Rouge',
                'order' => 3,
                'description' => 'La start en Rouge, un lieu emblématique de Cotonou, qui habite le centre de la ville.',
                'history' => 'La place de l\'Étoile Rouge est un monument historique circulaire marquant la période révolutionnaire marxiste-léniniste du Bénin sous le régime de Mathieu Kérékou.',
                'image_path' => null,
                'location' => "ST_GeomFromText('POINT(2.3954 6.3679)', 4326)",
            ],
            [
                'env_name' => 'Cotonou',
                'name' => 'la plus belle',
                'order' => 1,
                'description' => 'Je veille sur la cité depuis les hauteurs de mes trente mètres,Mais ne cherchez pas mon trône dans la forêt.J\'ai troqué l\'épée de mes ancêtres contre la fierté de tout un peuple.Je tourne le dos au grand bleu de l\'océan et fais face à la Marina,Gardiens du pouvoir d\'État et voisins du Palais sont mes plus proches voisins.',
                'history' => "Le Monument Amazone, ou l'Amazone (monument gigantesque), est une statue érigée en hommage aux Amazones du Dahomey, inaugurée le 30 juillet 2022 par le Président de la République du Bénin, Patrice Talon.\nsymbole de l’histoire du Bénin et de l’épopée des illustres personnages;        \nune source de fierté et un élan patriotique auprès de tous les Béninois ;       \nun intérêt pour la réappropriation du symbole identitaire fort de la femme béninoise ;\nune perpétuation dans le contexte national moderne du rôle déterminant de la femme dans la culture et dans l’histoire du peuple béninois ;",
                'image_path' => 'locations/HnvrwMkzuJBDmQSqmCCjKmoc3RcLq84aJNp5tL3l.jpg',
                'location' => "ST_GeomFromText('POINT(2.407578 6.348942)', 4326)",
            ],
            [
                'env_name' => 'Cotonou',
                'name' => 'la start',
                'order' => 1,
                'description' => 'Un "brave homme" vêtu de bronze garde mon sommet,D\'une main la houe, de l\'autre le bois qu\'il promet.Sous la vigie de Jacob, les routes se croisent en étoile ;Où suis-je, au cœur de la ville, avant que la nuit ne se dévoile ?',
                'history' => "La place de l'Étoile-Rouge est un grand carrefour de la ville de Cotonou. L’époque du marxisme au Bénin est marquée par plusieurs monuments dont elle est le plus grand[.\nL’étoile est le symbole des pays révolutionnaires.\n\nAu-dessus de l'étoile, s’élève une colonne surmontée par la statue d’un brave homme, « Jacob », ainsi appelé par le commun des Béninois, porteur :\n\nd'une arme pour rappeler aux Béninois qu’ils étaient soumis au service militaire obligatoire ;\nd'un fagot, représentant le bois de chauffe, source d’énergie des 90 % de la population béninoise;\net brandissant une houe, symbole de l’agriculture, socle de l’économie béninoise[",
                'image_path' => 'locations/bflicMBP40UVcDxTPJeNJfgWn4G1B2A2NZgyJ5vx.png',
                'location' => "ST_GeomFromText('POINT(2.409817 6.371435)', 4326)",
            ],
            [
                'env_name' => 'Cotonou',
                'name' => 'le cavalier',
                'order' => 1,
                'description' => 'Je suis né prince de sang royal dans les terres du nord (Kalalé),Mais c\'est à cheval que j\'ai défié l\'envahisseur pour ma liberté.Aujourd\'hui, mes sabots veillent sur les voyageurs du monde entier.Je trône au milieu du rond-point où les avions viennent s\'envoler.',
                'history' => "La statue de Bio Guera est située sur le rond-point de l’Aéroport international Cardinal Bernardin Gantin de Cadjehoun (AICBG) ;\nNé en 1856 et tombé au champ d’honneur le 17 décembre 1916 ;\nRésistant et « figure de la rébellion » aux côtés des peuples Wasangari, Boowo, Peul et Baatonnu de l’ancien territoire du Baru- tem.\nIl a lutté contre les privations de liberté, l’impôt de capitation, la conscription, le travail forcé, l’oppression coloniale ;\nIl a porté secours aux populations du village de Gbéku contre les exactions des Wasangari de Buanri au sud, Gberudaba et Bouka à l’est.\nBio Guera vivait à Gbasi - nord-ouest de Niki - lorsqu’éclata la guerre de résistance des Baatombu à la pénétration française ;\nBio Guera participa activement en août 1897 à la guerre dirigée par Saka Yerima (première occasion d’éprouver son courage) et a, plusieurs fois, mis en échec sur des expéditions l’armée coloniale ;\nIl a organisé le siège de Bembéréké puis, avec ses troupes, transféré la guerre à Baura au nord de Bembéréké ;\nAprès presque une année de combat à Baura, traqué, le chef guerrier tomba sous les balles assassines de l’envahisseur colonial, le 17 décembre 1916 ;\nDistingué « héros national » en 1975.",
                'image_path' => 'locations/BL30EOC7b66FfyAcjabLt9NrYCnOvw3VDMS8fWd6.jpg',
                'location' => "ST_GeomFromText('POINT(2.387544 6.350114)', 4326)",
            ],
        ];

        foreach ($locations as $loc) {
            DB::table('locations')->updateOrInsert(
                ['name' => $loc['name'], 'environment_id' => $envMap[$loc['env_name']]],
                [
                    'order' => $loc['order'],
                    'description' => $loc['description'],
                    'history' => $loc['history'],
                    'image_path' => $loc['image_path'],
                    'location' => DB::raw($loc['location']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 6. Énigmes
        $locMap = DB::table('locations')->pluck('id', 'name');
        $enigmas = [
            [
                'loc_name' => 'Dame de Fer',
                'difficulty' => 'enfant',
                'question_text' => 'Je suis une grande place animée, pleine de couleurs et de monde. Qui suis-je ?',
                'description' => null,
                'question_image' => '/images/enigmas/default.jpg',
                'hint_text' => 'Regarde les stands et les passants qui se promènent.',
                'hints' => '["Regarde les couleurs", "C\'est un lieu animé"]',
            ],
            [
                'loc_name' => 'La réunion des services publics',
                'difficulty' => '3',
                'question_text' => 'Mon architecture est officielle et imposante, et j’abrite des responsables du pays. Qui suis-je ?',
                'description' => null,
                'question_image' => '/images/enigmas/default.jpg',
                'hint_text' => 'Cherche le siège des ministères.',
                'hints' => '["Architecture officielle", "Responsables du pays"]',
            ],
            [
                'loc_name' => 'La start en Rouge',
                'difficulty' => 'enfant',
                'question_text' => 'Je suis une place avec une étoile et de belles devantures. Qui suis-je ?',
                'description' => null,
                'question_image' => '/images/enigmas/default.jpg',
                'hint_text' => 'Pense à une célèbre étoile rouge.',
                'hints' => '["Une étoile", "Belles devantures"]',
            ],
            [
                'loc_name' => 'la plus belle',
                'difficulty' => '1',
                'question_text' => 'Qui suis je? ?',
                'description' => null,
                'question_image' => 'images/enigmas/default.jpg',
                'hint_text' => 'j\'ai une tres grande reputation',
                'hints' => '["je suis une femme"]',
            ],
        ];

        foreach ($enigmas as $enigma) {
            DB::table('enigmas')->updateOrInsert(
                ['question_text' => $enigma['question_text'], 'location_id' => $locMap[$enigma['loc_name']]],
                [
                    'difficulty' => $enigma['difficulty'],
                    'description' => $enigma['description'],
                    'question_image' => $enigma['question_image'],
                    'hint_text' => $enigma['hint_text'],
                    'hints' => $enigma['hints'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 7. Trophées
        $trophies = [
            [
                'mairie_email' => null,
                'title' => 'Explorateur Novice',
                'description' => 'Vos premiers pas dans l\'histoire de la ville.',
                'min_points' => 1000,
                'image_path' => 'images/trophies/bronze.png',
            ],
            [
                'mairie_email' => null,
                'title' => 'Citadin Averti',
                'description' => 'Vous connaissez les rues comme votre poche.',
                'min_points' => 3000,
                'image_path' => 'images/trophies/silver.png',
            ],
            [
                'mairie_email' => null,
                'title' => 'Gardien du Patrimoine',
                'description' => 'Le secret des monuments n\'a plus de limite pour vous.',
                'min_points' => 5000,
                'image_path' => 'images/trophies/gold.png',
            ],
            [
                'mairie_email' => null,
                'title' => 'Maître des Énigmes',
                'description' => 'L\'élite des challengers de CityPlay.',
                'min_points' => 8000,
                'image_path' => 'images/trophies/platinum.png',
            ],
            [
                'mairie_email' => null,
                'title' => 'Légende Urbaine',
                'description' => 'Le trophée ultime, réservé aux plus grands.',
                'min_points' => 10000,
                'image_path' => 'images/trophies/legend.png',
            ],
            [
                'mairie_email' => 'billionstravel0@gmail.com',
                'title' => 'Kataklè  (Explorateur Novice)',
                'description' => "Le kataklè est un tabouret royal cérémoniel à trois pieds (tripode), emblématique de l'ancien royaume du Danhomé (actuel Bénin).     \nC'était le tout premier siège utilisé lors du sacre du roi. Avant de monter sur le trône, le souverain devait d'abord s'asseoir sur ce tabouret posé à même le sol. Ce rituel lui rappelait son humilité et ses origines terrestres avant son ascension.",
                'min_points' => 2000,
                'image_path' => 'trophies/AWCb38yipvTJDst20cTyxdnbS4cDfqMD42dyNpl6.png',
            ],
            [
                'mairie_email' => 'billionstravel0@gmail.com',
                'title' => 'Trône du Roi Béhanzin (Légende Urbaine)',
                'description' => "Le trône de Béhanzin fait référence à l'histoire du roi Gbêhanzin (1844-1906), le 11e souverain du puissant royaume du Dahomey (actuel Bénin).\nBéhanzin ou Behazin (Gbɛ̀hanzin en fon-gbe, anciennement transcrit Gbêhanzin ou  Gbèhanzin, ou Gbèhin azi bô ayidjlè Ahossou Gbowelé), né en 1845 et mort le 10 décembre 1906 à Alger (Algérie française) est un roi d'Abomey. Fils du roi Glélé, il est d'abord connu sous le nom d'Ahokponu puis de prince Kondo à partir de 1875. Il est traditionnellement (si on exclut la reine Hangbè et Adandozan) le onzième roi d'Abomey. Durant son règne, le royaume du Dahomey est défait, pour constituer la colonie du Dahomey, avec le rattachement de Porto-Novo du roi Toffa, son cousin et son ennemi.\n\nRoi du Dahomey du 6 janvier 1890 au 15 janvier 1894, date de sa reddition, déchu de son trône dès 1892, il meurt en exil à Alger.\n\nBéhanzin est considéré comme un héros par nombre de Béninois : c'est un personnage incontournable et populaire de la mémoire collective nationale.",
                'min_points' => 10000,
                'image_path' => 'trophies/5nU1bKnwnUNbTSctDue8F9E7dddvcLpN0fqxh98S.jpg',
            ],
        ];

        foreach ($trophies as $trophy) {
            $mairieId = null;
            if ($trophy['mairie_email']) {
                $mairieId = User::where('email', $trophy['mairie_email'])->value('id');
            }
            Trophy::updateOrCreate(
                ['title' => $trophy['title'], 'mairie_id' => $mairieId],
                [
                    'description' => $trophy['description'],
                    'min_points' => $trophy['min_points'],
                    'image_path' => $trophy['image_path'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
