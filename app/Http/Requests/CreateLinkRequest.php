<?php
// app/Http/Requests/CreateLinkRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url' => ['required', 'url', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'url.required' => 'URL is required',
            'url.url' => 'Please provide a valid URL',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('url') && !empty($this->url)) {
            $url = $this->url;
            if (!preg_match('~^(?:f|ht)tps?://~i', $url)) {
                $url = 'http://' . $url;
            }
            $this->merge(['url' => $url]);
        }
    }
}