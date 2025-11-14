<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEpisodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a|max:50000',
            'duration' => 'nullable|integer',
        ];
    }
}