<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CleanExpiredProfiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-profiles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supprime les sessions terminées et anonymise les profils de joueurs inactifs selon la rétention des mairies.';

    public function handle(): int
    {
        $retentionRows = DB::table('environments')
            ->select('mairie_id', 'data_retention_days')
            ->get();

        if ($retentionRows->isEmpty()) {
            $this->info('Aucun environnement trouvé.');
            return 0;
        }

        $minRetentionDays = $retentionRows->min('data_retention_days');
        $threshold = now()->subDays($minRetentionDays);

        $deletedSessions = DB::table('game_sessions')
            ->where('status', 'termine')
            ->where('updated_at', '<=', $threshold)
            ->delete();

        $this->info("Sessions terminées supprimées : {$deletedSessions}");

        $expiredUsers = DB::table('users')
            ->where('role', 'joueur')
            ->where('updated_at', '<=', $threshold)
            ->get();

        $anonymizedCount = 0;

        foreach ($expiredUsers as $user) {
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'name' => 'Anonyme ' . $user->id,
                    'email' => "anonymous+{$user->id}@example.com",
                    'password' => Hash::make(Str::random(64)),
                    'remember_token' => null,
                    'two_factor_code' => null,
                    'email_verified_at' => null,
                ]);

            $anonymizedCount++;
        }

        $this->info("Profils anonymisés : {$anonymizedCount}");

        Log::info('CleanExpiredProfiles executed', [
            'deleted_sessions' => $deletedSessions,
            'anonymized_users' => $anonymizedCount,
            'threshold' => $threshold->toDateTimeString(),
            'retention_days' => $minRetentionDays,
        ]);

        return 0;
    }
}
