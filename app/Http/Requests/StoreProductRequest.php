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
            'primary_image_index' => [
                'required',
                'integer',
                'min:0',
                // $attribute: the name of the field being validated (here, "primary_image_index").
                // $value: the actual value provided for that field.
                // $fail: a callback function that you call when the validation fails, passing an error message.
                function ($attribute, $value, $fail){
                    $images = $this->file('images') ?? [];
                    $count = is_array($images) ? count($images) : 0;
                    if ($count === 0){
                        $fail('You must upload at least one image before selecting a primary image');
                        return;
                    }
                    if(! is_int((int) $value) || (int) $value <0 || (int) $value >= $count ){
                        $fail("The selected {$attribute} is out of range. It must be between 0 and " . max(0, $count - 1));
                    }
                }
            ],

            // variants
            'variants'=>[
                'nullable',
                'array',
                'max:10',
                function($attribute, $value, $fail){
                    $keysExisted = [];
                    foreach ($value ?? [] as $variant){
                        $key = $variant['color_name'] ?? '' . '-' . $variant['size_value'];
                        if(in_array($key, $keysExisted)){
                            $fail('Duplicate variant combination (color + size) found'); 
                            break;
                        }
                        $keysExisted[] = $key;
                    }
                }
            ],
            'variants.*.color_name' => 'required_with:variants|string|max:255',
            'variants.*.color_hex' => 'required_with:variants|string|max:7',
            'variants.*.size_value' => 'required_with:variants|string|max:10',
            'variants.*.stock_quantity'=>'required_with:variants|integer|min:0',
            'variants.*.unit_price' => 'required_with:variants|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'images.required' => 'Please upload at least one product image.',
            'images.*.image' => 'Each file in images must be a valid image.',
            'images.*.mimes' => 'Allowed image types: jpeg, png, jpg, webp.',
            'variants.*.color_id.required_with' => 'Each variant must have a color_id.',
            'variants.*.size_id.required_with' => 'Each variant must have a size_id.',
        ];
    }
}
