<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
            'name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'category_id' => 'sometimes|required|exists:categories,id',

            'images' => 'sometimes|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'primary_image_index' => [
                'sometimes',
                'integer',
                'min:0', 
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

            'variants' => [
                'sometimes',
                'array',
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
            'variants.*.color_id' => 'required_with:variants|exists:colors,id',
            'variants.*.size_id' => 'required_with:variants|exists:sizes,id',
            'variants.*.stock_quantity' => 'required_with:variants|integer|min:0',
            'variants.*.unit_price' => 'required_with:variants|numeric|min:0',
        ];
    }
}
