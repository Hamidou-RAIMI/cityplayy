<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Environment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'data_retention_days',
        'conclusion_message',
        'mairie_id',
        'image_path',
    ];

    public function mairie()
    {
        return $this->belongsTo(User::class, 'mairie_id');
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
