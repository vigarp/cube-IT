<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\EventTrack;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventTrackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $slugInput = trim((string) $this->input('slug', ''));
        $fallbackSource = trim((string) $this->input('short_name', ''))
            ?: trim((string) $this->input('name', ''));

        $this->merge([
            'slug' => Str::slug($slugInput !== '' ? $slugInput : $fallbackSource),
            'show_as_pillar' => $this->boolean('show_as_pillar'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var EventTrack|null $track */
        $track = $this->route('track');

        $nameUnique = Rule::unique('event_tracks', 'name');
        $slugUnique = Rule::unique('event_tracks', 'slug');

        if ($track instanceof EventTrack) {
            $nameUnique->ignore($track->id);
            $slugUnique->ignore($track->id);
        }

        return [
            'name' => ['required', 'string', 'max:120', $nameUnique],
            'short_name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9\-]+$/', $slugUnique],
            'slogan' => ['nullable', 'string', 'max:255'],
            'accent_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'show_as_pillar' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama Event Track wajib diisi.',
            'name.unique' => 'Nama Event Track sudah terdaftar.',
            'short_name.required' => 'Nama singkat wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan oleh track lain.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'accent_color.required' => 'Warna aksen wajib dipilih.',
            'accent_color.regex' => 'Format warna aksen harus hex 6 digit (contoh: #4285F4).',
        ];
    }
}
