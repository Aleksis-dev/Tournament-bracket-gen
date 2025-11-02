<?php

namespace App\Http\Controllers\Tournament;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTMatchRequest;
use App\Http\Requests\UpdateTMatchRequest;
use App\Models\Tournament\Tournament;
use App\Services\Tournament\BracketGenerator;
use Illuminate\Validation\ValidationException;

class TMatchController extends Controller
{
    public function generateBracket(StoreTMatchRequest $request, Tournament $tournament) {

        $round = key_exists("round", $request->validated()) ? (int) $request->validated()["round"] : false;

        $service = app(BracketGenerator::class);

        try {
            $service->generateBracket($tournament, $round);
        } catch (ValidationException $e) {
            return response()->json([
                $e->errors()
            ], 422);
        }

        $tournament->load("matches");

        return response()->json([
            "matches" => $tournament->matches
        ], 200);
    }

    public function patchMatch(UpdateTMatchRequest $request, Tournament $tournament, $id) {
        $match = $tournament->matches()->where("id", $id)->first();

        $data = $request->validated();

        $teamAScore = $data["score_a"];
        $teamBScore = $data["score_b"];

        $winner = null;
        $loser = null;

        $winnerScore = $teamAScore;
        $loserScore = $teamBScore;

        if ($teamAScore > $teamBScore) {
            $winner = $match->team_a;
            $loser  = $match->team_b;
            $winnerScore = $teamAScore;
            $loserScore = $teamBScore;
        } elseif ($teamBScore > $teamAScore) {
            $winner = $match->team_b;
            $loser  = $match->team_a;
            $winnerScore = $teamBScore;
            $loserScore = $teamAScore;
        }

        $match->score_a = $teamAScore;
        $match->score_b = $teamBScore;
        if ($winner && $loser) {
            $match->winner = $winner;
            $match->loser = $loser;
        }

        $match->save();

        return response()->json([
            "winner" => [
                "name" => $winner,
                "score" => $winnerScore
            ],
            "loser" => [
                "name" => $loser,
                "score" => $loserScore
            ]
        ], 200);
    }
}
