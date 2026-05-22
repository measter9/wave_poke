<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class InfoRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pokemon_names' => ['array','min:1','required_without:pokemon_ids'],
            'pokemon_names.*' => ['string','required'],

            'pokemon_ids' => ['array','min:1','required_without:pokemon_names'],
            'pokemon_ids.*' => ['string','required'],
        ];
    }
}
