<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trophy extends Model
{
    use HasFactory;

    protected $fillable = [
        'mairie_id',
        'title',
        'description',
        'min_points',
        'image_path',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'trophy_user')
                    ->withPivot('earned_at')
                    ->withTimestamps();
    }

    public function mairie()
    {
        return $this->belongsTo(User::class, 'mairie_id');
    }
}
