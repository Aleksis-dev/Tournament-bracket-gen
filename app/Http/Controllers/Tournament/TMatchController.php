<?php

namespace App\Http\Controllers\Tournament;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTMatchRequest;
use App\Http\Requests\UpdateTMatchRequest;
use App\Models\Tournament\Tournament;
use App\Services\Tournament\BracketGenerator;
use App\Services\Tournament\PatchMatch;

class TMatchController extends Controller
{
    public function generateBracket(StoreTMatchRequest $request, Tournament $tournament) {
        $service = app(BracketGenerator::class);

        $service->generateBracket($request, $tournament);

        $matches = $tournament->load("matches")->matches;

        return response()->json([
            "matches" => $matches
        ], 200);
    }

    public function patchAMatch(UpdateTMatchRequest $request, Tournament $tournament, $id) {
        $service = app(PatchMatch::class);

        $match = $tournament->matches()->where("id", $id)->first();

        $data = $service->patchAMatch($request, $match);

        return response()->json(["match" => $data], 200);
    }

    public function fetchAllMatches(Tournament $tournament) {
        $matches = $tournament->load("matches")->matches;

        return response()->json([
            "matches" => $matches
        ], 200);
    }
}
