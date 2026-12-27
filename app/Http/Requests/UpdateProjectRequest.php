<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2000'],
            'category'    => ['required', 'string', 'max:80'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'tech_stack'  => ['nullable', 'string', 'max:255'],
            'featured'    => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Please enter a project title.',
            'description.required' => 'Please provide a brief project description.',
            'category.required'    => 'Please select or enter a project category.',
            'project_url.url'      => 'Please enter a valid URL (including https://).',
        ];
    }
}
