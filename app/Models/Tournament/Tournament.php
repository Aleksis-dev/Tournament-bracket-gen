<?php

namespace App\Models\Tournament;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    /** @use HasFactory<\Database\Factories\Tournament\TournamentFactory> */
    use HasFactory;

    public $fillable = ["name", "max_teams", "winner"];

    public function matches() {
        return $this->hasMany(TMatch::class);
    }

    public function teams() {
        return $this->hasMany(Team::class);
    }
}
