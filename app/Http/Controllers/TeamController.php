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

    /**
     * Créer une équipe (API Web)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $inviteToken = Str::random(10);

        $teamId = DB::table('teams')->insertGetId([
            'name' => $validated['name'],
            'creator_id' => $user->id,
            'invite_token' => $inviteToken,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('team_user')->insert([
            'team_id' => $teamId,
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Équipe créée avec succès.',
            'team' => [
                'id' => $teamId,
                'name' => $validated['name'],
                'invite_token' => $inviteToken,
                'invite_url' => route('player.game.default') . '?team_token=' . $inviteToken,
            ]
        ]);
    }

    /**
     * Récupérer l'équipe active de l'utilisateur (API Web)
     */
    public function getActiveTeam(Request $request): JsonResponse
    {
        $user = $request->user();

        $team = DB::table('teams')
            ->join('team_user', 'teams.id', '=', 'team_user.team_id')
            ->where('team_user.user_id', $user->id)
            ->select('teams.*')
            ->orderBy('teams.created_at', 'desc')
            ->first();

        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune équipe active.',
            ]);
        }

        $members = DB::table('team_user')
            ->join('users', 'team_user.user_id', '=', 'users.id')
            ->where('team_user.team_id', $team->id)
            ->select('users.id', 'users.name')
            ->get();

        return response()->json([
            'success' => true,
            'team' => [
                'id' => $team->id,
                'name' => $team->name,
                'invite_token' => $team->invite_token,
                'invite_url' => route('player.game.default') . '?team_token=' . $team->invite_token,
                'members' => $members,
            ]
        ]);
    }
}