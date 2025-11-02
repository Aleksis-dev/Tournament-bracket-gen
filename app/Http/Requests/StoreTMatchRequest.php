<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTMatchRequest extends FormRequest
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
            "round" => "numeric|min:1"
        ];
    }

    public function withValidator(Validator $validator) {
        $validator->after(function ($validator) {
            $tournament = $this->route("tournament");

            $currentTeamCount = $tournament->teams()->count();

            if (($currentTeamCount < 2) || ($currentTeamCount & ($currentTeamCount - 1))) {
                $validator->errors()->add("team_count", $tournament->name . " tournament doesn't have enough teams to generate brackets with!");
            }  
        });
    }
}
