<?php

namespace App\Models\Tournament;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TMatch extends Model
{
    /** @use HasFactory<\Database\Factories\Tournament\TMatchFactory> */
    use HasFactory;

    public $fillable = ["team_a", "team_b", "score_a", "score_b", "winner", "loser", "round"];

    public function tournament() {
        return $this->belongsTo(Tournament::class);
    }
}
