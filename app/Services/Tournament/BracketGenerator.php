<?php

namespace App\Services\Tournament;

use App\Http\Requests\StoreTMatchRequest;
use Illuminate\Validation\ValidationException;
use App\Models\Tournament\Tournament;

class BracketGenerator
{

    protected $tournament;
    protected $round;

    private function defaultBracket($teams) {
        return [
            "team_a" => $teams[0]->name,
            "team_b" => $teams[1]->name,
            "round" => $this->round
        ];
    }

    private function finalBracket($teams) {
        return [
            "team_a" => $teams[0]->name,
            "team_b" => $teams[0]->name,
            "winner" => $teams[0]->name,
            "round" => $this->round
        ];
    }

    private function constructBrackets($brackets, bool $final) {
        $data = $final ? $this->finalBracket($brackets) : $this->defaultBracket($brackets);

        $this->tournament->matches()->create($data);
    } 

    private function validate($tournament, $round) {
        $this->round = $round;
        $this->tournament = $tournament;

        if ($this->tournament->matches()->where("round", $this->round)->exists()) {
            throw ValidationException::withMessages([
                "round_happened" => "Round " . $this->round . " has already happened!"
            ]);
        }

        $teams = [];

        if ($this->round > 1) {
            $roundToCheck = ($this->round - 1);

            $unresolvedMatch = $tournament->matches()->where("round", $roundToCheck)->firstWhere("winner", null);

            if ($unresolvedMatch) {
                throw ValidationException::withMessages([
                    "message" => $this->tournament->name . " has unresolved matches!",
                    "unresolved_match" => $unresolvedMatch
                ]);
            }

            $teams = $this->tournament->teams()->whereIn("name", function ($query) use ($roundToCheck) {
                $query->select("winner")->from("t_matches")->where("round", $roundToCheck)->whereNotNull("winner")->whereColumn("team_a", "!=", "team_b");
            })->get();

            if ($teams->count() === 0 ) {
                throw ValidationException::withMessages([
                    "message" => "Not enough teams to generate brackets with!"
                ]);
            }

        } else {
            $teams = $this->tournament->teams;
        }

        $final = $teams->count() < 2;

        $teams->shuffle()->chunk(2)->each(function ($pair) use ($final) {
            $this->constructBrackets($pair, $final);
        });
    }

    public function generateBracket(StoreTMatchRequest $request, Tournament $tournament) {
        $this->validate($tournament, key_exists("round", $request->validated()) ? (int) $request->validated()["round"] : 1);
    }
}
