<?php

namespace App\Services\Tournament;

use App\Http\Requests\UpdateTMatchRequest;

class PatchMatch
{
    protected $match;
    protected $data;

    protected function setScores(array $scores) {
        if (isset($scores[0]) && isset($scores[2])) {
            $this->match->winner = $scores[0];
            $this->match->loser = $scores[2];
        }
        if ($this->match->winner === $this->match->team_a) {
            $this->match->score_a = $scores[1];
            $this->match->score_b = $scores[3];
        } else {
            $this->match->score_a = $scores[3];
            $this->match->score_b = $scores[1];
        }
        $this->data["winner_score"] = $scores[1];
        $this->data["loser_score"] = $scores[3];
    }

    public function patchAMatch(UpdateTMatchRequest $request, Object $match) {
        $this->match = $match;

        $teamAScore = $request->validated()["score_a"];
        $teamBScore = $request->validated()["score_b"];

        if ($teamAScore > $teamBScore) {
            $data = [
                $this->match->team_a,
                $teamAScore,
                $this->match->team_b,
                $teamBScore
            ];

            $this->setScores($data);
        } elseif ($teamBScore > $teamAScore) {
            $data = [
                $this->match->team_b,
                $teamBScore,
                $this->match->team_a,
                $teamAScore
            ];

            $this->setScores($data);
        } else {
            $data = [
                null,
                $teamBScore,
                null,
                $teamAScore
            ];

            $this->setScores($data);
        }

        $this->match->save();

        return response()->json([
            "winner" => [
                "name" => $this->match->winner,
                "score" => $this->data["winner_score"]
            ],
            "loser" => [
                "name" => $this->match->loser,
                "score" => $this->data["loser_score"]
            ]
        ], 200);
    }
}
