<?php

namespace App\Http\Requests\Api\Product;

use App\Enum\ProductStatus;
use App\Traits\ApiResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UpdateProductRequest extends FormRequest
{
    use ApiResponseTrait;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product');

        return [
            'sku' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId)
            ],
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0', 'regex:/^\d+(\.\d{1,2})?$/'],
            'stock_quantity' => ['sometimes', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'string', Rule::in(ProductStatus::values())],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $hasData = collect(['sku', 'name', 'price', 'stock_quantity', 'low_stock_threshold', 'status'])
                ->some(fn($field) => $this->has($field));
            
            if (!$hasData && !$this->has('description')) {
                $validator->errors()->add(
                    'fields',
                    __('At least one field is required to update the product')
                );
            }
        });
    }


    protected function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator, response()->json([
            'success' => false,
            'message' => __('Validation failed'),
            'errors' => $validator->errors()->toArray(),
        ], 422));
    }
}
