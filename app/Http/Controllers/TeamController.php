<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function joinByInviteToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'invite_token' => ['required', 'string', 'exists:teams,invite_token'],
        ]);

        $team = DB::table('teams')
            ->where('invite_token', $validated['invite_token'])
            ->first();

        if (! $team) {
            return response()->json([
                'success' => false,
                'message' => 'Équipe introuvable.',
            ], 404);
        }

        $memberCount = DB::table('team_user')
            ->where('team_id', $team->id)
            ->count();

        if ($memberCount >= 10) {
            return response()->json([
                'success' => false,
                'message' => 'Cette équipe a déjà 10 membres.',
            ], 422);
        }

        $userId = $request->user()->id;

        $alreadyMember = DB::table('team_user')
            ->where('team_id', $team->id)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyMember) {
            return response()->json([
                'success' => true,
                'message' => 'Vous faites déjà partie de cette équipe.',
                'team_id' => $team->id,
                'team_name' => $team->name,
            ]);
        }

        DB::table('team_user')->insert([
            'team_id' => $team->id,
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vous avez rejoint l’équipe avec succès.',
            'team_id' => $team->id,
            'team_name' => $team->name,
        ]);
    }
}
