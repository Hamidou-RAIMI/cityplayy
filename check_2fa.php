<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$email = 'florenceaveolideha@gmail.com';

$user = DB::table('users')->where('email', $email)->first();

if ($user) {
    echo "Utilisateur trouvé !\n";
    echo "ID: {$user->id}\n";
    echo "Nom: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Rôle: {$user->role}\n";
    echo "Two Factor Code avant: " . ($user->two_factor_code ?? 'NULL') . "\n";

    // Activer la 2FA
    DB::table('users')->where('email', $email)->update([
        'two_factor_code' => '123456',
        'two_factor_expires_at' => now()->addMinutes(10),
    ]);

    $userUpdated = DB::table('users')->where('email', $email)->first();
    echo "\nTwo Factor Code après: {$userUpdated->two_factor_code}\n";
    echo "2FA activé avec succès !\n";
} else {
    echo "Utilisateur avec l'email {$email} NON TROUVÉ !\n";
    echo "Liste des utilisateurs en base :\n";
    $allUsers = DB::table('users')->get();
    foreach ($allUsers as $u) {
        echo "- {$u->name} ({$u->email})\n";
    }
}
