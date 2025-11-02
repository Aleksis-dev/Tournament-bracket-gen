<?php

namespace App\Http\Controllers\Tournament;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTournamentRequest;
use App\Http\Requests\UpdateTournamentRequest;
use App\Models\Tournament\Tournament;

class TournamentController extends Controller
{
    public function createTournament(StoreTournamentRequest $request) {
        $tournament = Tournament::create($request->validated());

        return response()->json([
            $tournament
        ], 200);
    }
}
