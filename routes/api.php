<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Tournament\TournamentController;
use App\Http\Controllers\Tournament\TeamController;
use App\Http\Controllers\Tournament\TMatchController;

Route::prefix("/v1")->group(function () {
    Route::post("tournaments", [TournamentController::class, "createTournament"]);
    Route::post("{tournament}/teams", [TeamController::class, "createTeam"]);
    Route::post("{tournament}/generate-bracket", [TMatchController::class, "generateBracket"]);
    Route::patch("{tournament}/{id}/patch", [TMatchController::class, "patchAMatch"]);
    Route::get("{tournament}/matches", [TMatchController::class, "fetchAllMatches"]);
});
