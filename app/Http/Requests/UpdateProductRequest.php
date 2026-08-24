<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'itemname' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'qty' => [
                'required',
                'integer',
                'min:0',
            ],

            'color' => [
                'nullable',
                'string',
                'max:100',
            ],

            'itemgroupno' => [
                'required',
                'integer',
                'exists:itemgroups,id',
            ],

            // في التعديل الصورة ليست إجبارية
            'image' => [
                'nullable',
                'image',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'itemname.required' => 'اسم المنتج مطلوب.',
            'price.required' => 'السعر مطلوب.',
            'price.numeric' => 'السعر يجب أن يكون رقمًا.',
            'qty.required' => 'الكمية مطلوبة.',
            'qty.integer' => 'الكمية يجب أن تكون رقمًا صحيحًا.',
            'itemgroupno.required' => 'التصنيف مطلوب.',
            'itemgroupno.exists' => 'التصنيف المحدد غير موجود.',
            'image.image' => 'الملف يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2MB.',
        ];
    }
}
