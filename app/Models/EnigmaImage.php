<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnigmaImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'enigma_id',
        'image_path',
    ];

    public function enigma()
    {
        return $this->belongsTo(Enigma::class);
    }
}
