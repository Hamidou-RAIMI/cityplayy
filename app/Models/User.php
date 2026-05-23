<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'password_changed', 'two_factor_code', 'two_factor_expires_at', 'profile_photo_path'])]
#[Hidden(['password', 'remember_token', 'two_factor_code', 'two_factor_expires_at'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $appends = [
        'profile_photo_url',
    ];

    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo_path
            ? asset('storage/' . $this->profile_photo_path)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }

    public function environments()
    {
        return $this->hasMany(Environment::class, 'mairie_id');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class)->withTimestamps();
    }

    public function createdTeams()
    {
        return $this->hasMany(Team::class, 'creator_id');
    }

    public function gameSessions()
    {
        return $this->hasMany(GameSession::class);
    }

    public function enigmas()
    {
        return $this->belongsToMany(Enigma::class, 'enigma_user', 'user_id', 'enigma_id')
            ->withPivot('points', 'solved_at', 'abandoned_at', 'is_new', 'session_id')
            ->withTimestamps();
    }

    public function trophies()
    {
        return $this->belongsToMany(Trophy::class, 'trophy_user')
                    ->withPivot('earned_at')
                    ->withTimestamps();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'password_changed' => 'boolean',
            'two_factor_expires_at' => 'datetime',
        ];
    }
}
