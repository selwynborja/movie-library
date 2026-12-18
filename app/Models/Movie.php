<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'director',
        'genre',
        'release_year',
        'synopsis',
        'poster_url',
    ];

    public function getPosterAttribute(): ?string { if (! $this->poster_url) { return null; } return str_starts_with($this->poster_url, 'http') ? $this->poster_url : asset('storage/' . $this->poster_url); }
}