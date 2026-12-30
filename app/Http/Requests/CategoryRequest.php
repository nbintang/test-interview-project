<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        $unique = Rule::unique('categories', 'name');
        if ($category = $this->route('category')) {
            $unique->ignore($category);
        }

        return [
            'name' => ['required', 'string', 'max:100', $unique],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
