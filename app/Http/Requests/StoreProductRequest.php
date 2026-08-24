<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * هل المستخدم مسموح له بتنفيذ الطلب؟
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * قواعد التحقق من البيانات
     */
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

            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
        ];
    }

    /**
     * رسائل الخطأ المخصصة
     */
    public function messages(): array
    {
        return [
            'itemname.required' => 'اسم المنتج مطلوب.',
            'itemname.string' => 'اسم المنتج يجب أن يكون نصًا.',
            'itemname.max' => 'اسم المنتج طويل جدًا.',

            'price.required' => 'السعر مطلوب.',
            'price.numeric' => 'السعر يجب أن يكون رقمًا.',
            'price.min' => 'السعر لا يمكن أن يكون أقل من صفر.',

            'qty.required' => 'الكمية مطلوبة.',
            'qty.integer' => 'الكمية يجب أن تكون رقمًا صحيحًا.',
            'qty.min' => 'الكمية لا يمكن أن تكون سالبة.',

            'itemgroupno.required' => 'التصنيف مطلوب.',
            'itemgroupno.exists' => 'التصنيف المحدد غير موجود.',

            'image.image' => 'الملف يجب أن يكون صورة.',
            'image.mimes' => 'نوع الصورة يجب أن يكون jpeg أو png أو jpg أو webp.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2MB.',
        ];
    }
}
