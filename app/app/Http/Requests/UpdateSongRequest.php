<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class UpdateSongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $album = $this->route('album');
        $song = $this->route('song');

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('songs')
                    ->where(fn ($q) => $q->where('album_id', $album->id))
                    ->ignore($song->id),
            ],
            'duration' => ['nullable', 'integer', 'min:1'],
            'lyrics' => ['nullable', 'string'],
        ];
    }
}
