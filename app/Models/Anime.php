<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anime extends Model
{
    /** @use HasFactory<\Database\Factories\AnimeFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'english_title',
        'japanese_title',
        'release_date',
        'poster_path',
        'description',
        'rating',
    ];
}
