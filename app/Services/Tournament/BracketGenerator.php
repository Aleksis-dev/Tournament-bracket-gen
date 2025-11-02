<?php

namespace App\Services\Tournament;

use App\Models\Tournament\Tournament;
use Illuminate\Validation\ValidationException;

class BracketGenerator
{
    protected function defaultBracket(Tournament $tournament, $teams, $round) {
        $tournament->matches()->create([
            "team_a" => $teams[0]->name,
            "team_b" => $teams[1]->name,
            "round" => $round
        ]);
    }

    protected function finalBracket(Tournament $tournament, $team, $round) {
        $tournament->matches()->create([
            "team_a" => $team[0]->name,
            "team_b" => $team[0]->name,
            "winner" => $team[0]->name,
            "loser" => "NONE",
            "round" => $round
        ]);
    }

    protected function validateBracket(Tournament $tournament, $teams, $round, $final) {
        if (!$round || $round < 1) {
            $round = 1;
            $previousRound = true;
        }

        if ($tournament->matches()->where("round", $round)->exists()) {
           throw ValidationException::withMessages(["round_exists" => "Round $round already happened!"]);
        }

        $previousRound = $tournament->matches()->where("round", $round - 1)->exists() || $round === 1;

        if (!$previousRound) {
            throw ValidationException::withMessages(["round_happened" => "Round " . ($round - 1) . " hasn't happened yet!"]);
        }

        if ($final) {
            $this->finalBracket($tournament, $teams, $round);
        } else {
            if ($teams->count() === 2) {
                $this->defaultBracket($tournament, $teams, $round);
            } else {
                throw ValidationException::withMessages(["team_count" => $tournament->name . " failed to generate bracket"]);
            }
        }
    }

    public function generateBracket(Tournament $tournament, $round) {

        $teams = [];

        if ($round && $round >= 2) {
            $rToCheck = $round - 1;
            $unresolvedMatch = $tournament->matches()->where("round", $rToCheck)->whereNull("winner")->first();

            if ($unresolvedMatch) {
                throw ValidationException::withMessages([
                    "message" => $tournament->name . " tournament has an unresolved match!",
                    "unresolved_match" => $unresolvedMatch
                ]);
            }

            $teams = $tournament->teams()->whereIn("name", function ($query) use ($rToCheck) {
                $query->select("winner")->from("t_matches")->where("round", $rToCheck)->whereNotNull("winner")->whereColumn("team_a", "!=", "team_b");
            })->get();

        } else {
            $teams = $tournament->load("teams")->teams;
        }

        if ($teams->count() === 0) {
            throw ValidationException::withMessages([
                "insufficient_team_count" => "No more teams to generate brackets with!"
            ]);
        }
        
        $final = $teams->count() <= 1;

        $teams->shuffle()->chunk(2)->each(function ($pair) use ($tournament, $round, $final) {
            $this->validateBracket($tournament, $pair, $round, $final);
        });
    }
}