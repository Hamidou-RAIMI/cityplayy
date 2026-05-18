<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    /**
     * Permet à une Mairie de générer un jeton/lien d'invitation unique pour son environnement.
     */
    public function generateInvite(Request $request)
    {
        //  Récupérer l'environnement (la ville) géré par la mairie connectée
        $environment = Environment::where('mairie_id', Auth::id())->firstOrFail();

        //  Générer un token unique de 16 caractères pour le lien profond
        $token = Str::random(16);

        
        //on insère le jeton directement dans une table 'invitations'
        DB::table('invitations')->insert([
            'environment_id' => $environment->id,
            'token' => $token,
            'max_uses' => $request->input('max_uses', 10), 
            'uses_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        //  Générerl'URL finale que le joueur va recevoir sur son téléphone
        $gameUrl = route('player.game', ['token' => $token]);

        //  Retourner à la page avec le lien généré
        return back()->with('success', 'Lien d\'accès pour les joueurs généré avec succès : ' . $gameUrl);
    }

    /**
     * Logique existante : Rejoinddre une équipe viaa son invite_token (API)
     */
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