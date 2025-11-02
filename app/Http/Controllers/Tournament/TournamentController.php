<?php

namespace App\Http\Controllers\Tournament;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTournamentRequest;
use App\Models\Tournament\Tournament;

class TournamentController extends Controller
{
    public function createTournament(StoreTournamentRequest $request) {
        $tournament = Tournament::create($request->validated());

        return response()->json([
            $tournament
        ], 200);
    }

    public function index() {
        $tournaments = Tournament::all();
        return response()->json([
            $tournaments
        ], 200);
    }
}
