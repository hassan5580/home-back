<?php

namespace App\Http\Requests\Admin;

class UpdateProductRequest extends BaseAdminRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'des' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['nullable', 'boolean'],
            'images' => ['sometimes', 'array'],
            'images.*' => ['sometimes', 'file', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.sometimes' => 'اسم المنتج مطلوب.',
            'name.string' => 'اسم المنتج يجب أن يكون نصًا.',
            'name.max' => 'اسم المنتج يجب ألا يتجاوز 255 حرفًا.',
            'des.string' => 'وصف المنتج يجب أن يكون نصًا.',
            'price.sometimes' => 'السعر مطلوب.',
            'price.numeric' => 'السعر يجب أن يكون رقمًا.',
            'price.min' => 'السعر يجب ألا يقل عن صفر.',
            'status.boolean' => 'حالة المنتج يجب أن تكون صحيحة أو غير صحيحة.',
            'images.*.file' => 'كل صورة يجب أن تكون ملفًا.',
            'images.*.mimes' => 'كل صورة يجب أن تكون من نوع jpeg, jpg, png, gif, أو webp.',
            'images.*.max' => 'كل صورة يجب ألا تتجاوز 2048 كيلوبايت.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم المنتج',
            'des' => 'وصف المنتج',
            'price' => 'السعر',
            'status' => 'حالة المنتج',
            'images' => 'الصور',
        ];
    }
}
