<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Enigma extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'question_text',
        'description',
        'hint_text',
        'hints',
        'difficulty',
        'question_image',
    ];

    protected $casts = [
        'hints' => 'array',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function images()
    {
        return $this->hasMany(EnigmaImage::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'enigma_user', 'enigma_id', 'user_id')
            ->withPivot('points', 'solved_at', 'abandoned_at', 'is_new', 'session_id')
            ->withTimestamps();
    }

    /**
     * Obtient le statut d'une énigme pour un utilisateur donné
     * Retourne: 'new', 'playing', 'abandoned', 'solved'
     */
    public function getStatusForUser($userId)
    {
        $record = DB::table('enigma_user')
            ->where('enigma_id', $this->id)
            ->where('user_id', $userId)
            ->first();

        if (!$record) {
            return 'new';
        }

        if ($record->solved_at) {
            return 'solved';
        }

        if ($record->abandoned_at) {
            return 'abandoned';
        }

        return 'playing';
    }

    /**
     * Obtient le label du statut en français
     */
    public function getStatusLabel($status)
    {
        $labels = [
            'new' => 'Nouvelle',
            'playing' => 'En cours',
            'abandoned' => 'Abandonnée',
            'solved' => 'Résolue',
        ];

        return $labels[$status] ?? $status;
    }

    /**
     * Obtient la couleur du badge selon le statut
     */
    public function getStatusColor($status)
    {
        $colors = [
            'new' => 'bg-green-100 text-green-700 border border-green-300',
            'playing' => 'bg-yellow-100 text-yellow-700 border border-yellow-300',
            'abandoned' => 'bg-red-100 text-red-700 border border-red-300',
            'solved' => 'bg-blue-100 text-blue-700 border border-blue-300',
        ];

        return $colors[$status] ?? 'bg-slate-100 text-slate-700';
    }
}
