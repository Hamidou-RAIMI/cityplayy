<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
