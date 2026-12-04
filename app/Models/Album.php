<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist',
        'release_year',
        'genre',
        'description',
        'cover_url',
    ];

    public function songs()
    {
        return $this->hasMany(Song::class)->orderBy('track_number');
    }
}
