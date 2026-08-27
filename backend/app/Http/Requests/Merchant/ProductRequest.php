<?php

declare(strict_types=1);

namespace App\Http\Requests\Merchant;

use App\Domain\Products\Enums\ProductStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:1', 'max:100000000'],
            'status' => ['sometimes', Rule::enum(ProductStatus::class)],
        ];
    }
}
