<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->sku)) {
            $this->merge(['sku' => strtoupper(trim($this->sku))]);
        }
    }

    public function rules(): array
    {
        $unique = Rule::unique('products', 'sku');
        if ($product = $this->route('product')) {
            $unique->ignore($product);
        }

        return [
            'category_id' => ['required', 'integer', 'min:1', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:50', 'regex:/\A[A-Z0-9-]+\z/', $unique],
            'price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
