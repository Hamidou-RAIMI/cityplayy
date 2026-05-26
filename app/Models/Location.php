<?php

namespace App\Models;

use App\Casts\PointCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class Location extends Model
{
    use HasFactory;
protected $fillable = [
    'name',
    'order',
    'description',
    'history',
    'image_path',
    'environment_id',
    'location'
];
    protected function casts(): array
    {
        return [
            'location' => PointCast::class,
        ];
    }

    public function environment()
    {
        return $this->belongsTo(Environment::class);
    }

    public function enigmas()
    {
        return $this->hasMany(Enigma::class);
    }

    public static function point(float $latitude, float $longitude): Expression
    {
        return DB::raw("ST_GeomFromText('POINT({$longitude} {$latitude})', 4326)");
    }
}
