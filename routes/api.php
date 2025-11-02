<?php

use App\Http\Controllers\Tournament\TournamentController;
use App\Http\Controllers\Tournament\TeamController;
use App\Http\Controllers\Tournament\TMatchController;

use Illuminate\Support\Facades\Route;

Route::prefix("v1")->group(function() {
    Route::post("tournaments", [TournamentController::class, "createTournament"]);
    Route::post("{tournament}/teams", [TeamController::class, "createTeam"]);
    Route::post("{tournament}/generate-bracket", [TMatchController::class, "generateBracket"]);
    Route::patch("{tournament}/{id}/patch", [TMatchController::class, "patchMatch"]);
    Route::get("tournaments", [TournamentController::class, "index"]);
});
