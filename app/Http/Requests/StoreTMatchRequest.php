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
            "round" => "numeric"
        ];
    }

    public function withValidator(Validator $validator) {
        $validator->after(function ($validator) {
            $tournament = $this->route("tournament");

            $teamCount = $tournament->teams()->count();

            if (($teamCount < 2) || ($teamCount & ($teamCount - 1))) {
                $validator->errors()->add("tournament_teams", $tournament->name . " doesn't have enough teams to generate brackets!");
            }
        });
    }
}
