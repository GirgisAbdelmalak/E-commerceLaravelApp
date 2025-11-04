<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',

            // Images
            'images'=> "required|array|min:1",
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'primary_image_index' => 'required|integer|min:0',

            // variants
            'variants'=>'nullable|array',
            'variants.*.color_id'=>'required_with:variants|exists:colors,id',
            'variants.*.size_id'=>'required_with:variants|exists:sizes,id',
            'variants.*.stock_quantity'=>'required_with:variants|integer|min:0',
            'variants.*.unit_price' => 'required_with:variants|numeric|min:0',
        ];
    }
}
