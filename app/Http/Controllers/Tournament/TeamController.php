<?php

namespace App\Http\Controllers\Tournament;
use App\Http\Controllers\Controller;

use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Tournament\Team;
use App\Models\Tournament\Tournament;

class TeamController extends Controller
{
    public function createTeam(StoreTeamRequest $request, Tournament $tournament) {
        $team = $tournament->teams()->create($request->validated());

        return response()->json([
            $team
        ], 200);
    }
}
