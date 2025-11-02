<?php

namespace App\Models\Tournament;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    /** @use HasFactory<\Database\Factories\Tournament\TeamFactory> */
    use HasFactory;

    public $fillable = ["name"];

    public function tournament() {
        return $this->belongsTo(Tournament::class);
    }
}
