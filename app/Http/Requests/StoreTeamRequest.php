<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTeamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|max:40"
        ];
    }

    public function withValidator(Validator $validator) {
        $validator->after(function ($validator) {
            $tournament = $this->route("tournament");

            $maxTeamCount = $tournament->max_teams;

            $currentTeamCount = $tournament->teams()->count();

            if ($currentTeamCount >= $maxTeamCount) {
                $validator->errors()->add("tournament_capacity", $tournament->name . " tournament is full!");
            }
        });
    } 
}
