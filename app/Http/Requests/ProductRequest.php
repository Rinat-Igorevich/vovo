<?php

namespace App\Http\Requests;

use App\Enums\PerPage;
use App\Enums\ProductSort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q'           => 'nullable|string|max:255',
            'price_from'  => 'nullable|numeric|min:0',
            'price_to'    => 'nullable|numeric|min:0',
            'category_id' => 'nullable|integer|exists:categories,id',
            'in_stock'    => 'nullable|in:true,false,1,0',
            'rating_from' => 'nullable|numeric|between:0,5',
            'sort'        => ['nullable', 'string', Rule::in(ProductSort::values())],
            'per_page'    => ['nullable', 'integer', Rule::in(PerPage::values())],
        ];
    }
}
