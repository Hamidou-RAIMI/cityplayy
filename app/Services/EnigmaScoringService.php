<?php

namespace App\Services;

use App\Models\Enigma;
use App\Models\GameSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class EnigmaScoringService
{
    public function awardPoints(User $player, Enigma $enigma, GameSession $session): int
    {
        $points = 100;

        return match ($session->mode) {
            'equipe' => $this->awardTeamPoints($player, $enigma, $session, $points),
            'challenge' => $this->awardChallengePoints($player, $enigma, $session, $points),
            default => throw new \InvalidArgumentException("Mode de session inconnu : {$session->mode}"),
        };
    }

    protected function awardTeamPoints(User $player, Enigma $enigma, GameSession $session, int $points): int
    {
        $teamId = $session->team_id ?? $player->team_id;

        if (! $teamId) {
            throw new \RuntimeException('Le mode équipe nécessite un identifiant d’équipe.');
        }

        $memberIds = DB::table('team_user')
            ->where('team_id', $teamId)
            ->pluck('user_id')
            ->toArray();

        $now = Carbon::now();

        foreach ($memberIds as $memberId) {
            DB::table('enigma_user')->updateOrInsert(
                [
                    'user_id' => $memberId,
                    'enigma_id' => $enigma->id,
                    'session_id' => $session->id,
                ],
                [
                    'solved_at' => $now,
                    'points' => $points,
                ]
            );
        }

        DB::table('teams')->where('id', $teamId)->increment('score', $points);

        return $points;
    }

    protected function awardChallengePoints(User $player, Enigma $enigma, GameSession $session, int $points): int
    {
        $alreadySolved = DB::table('enigma_user')
            ->where('enigma_id', $enigma->id)
            ->where('session_id', $session->id)
            ->where('user_id', $player->id)
            ->exists();

        if ($alreadySolved) {
            return 0;
        }

        $solverCount = DB::table('enigma_user')
            ->where('enigma_id', $enigma->id)
            ->where('session_id', $session->id)
            ->count();

        $award = match ($solverCount) {
            0 => $points,
            1 => (int) floor($points / 2),
            default => 0,
        };

        DB::table('enigma_user')->insert([
            'user_id' => $player->id,
            'enigma_id' => $enigma->id,
            'session_id' => $session->id,
            'points' => $award,
            'solved_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return $award;
    }
}
