<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTournamentRequest extends FormRequest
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
            "name" => "required|max:100",
            "max_teams" => ["required", "numeric", function ($attribute, $value, $fail) {
                $value = (int) $value;

                if (($value < 2) || ($value & ($value - 1))) {
                    $fail($attribute . " must be to the power of 2! [2,4,8,16,32...]");
                }
            }]
        ];
    }
}
