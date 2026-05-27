<?php

namespace App\Http\Requests\Admin;

class UpdateSettingRequest extends BaseAdminRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['sometimes', 'string', 'max:255'],
            'logo' => ['nullable', 'image'],
            'favicon' => ['nullable', 'image'],
            'country' => ['sometimes', 'string', 'max:255'],
            'state' => ['sometimes', 'string', 'max:255'],
            'city' => ['sometimes', 'string', 'max:255'],
            'address' => ['sometimes', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'phone' => ['sometimes', 'string', 'max:30'],
            'email' => ['sometimes', 'email'],
        ];
    }

    public function messages(): array
    {
        return [
            'site_name.sometimes' => 'اسم الموقع مطلوب.',
            'site_name.string' => 'اسم الموقع يجب أن يكون نصًا.',
            'site_name.max' => 'اسم الموقع يجب ألا يتجاوز 255 حرفًا.',
            'logo.image' => 'الشعار يجب أن يكون صورة.',
            'favicon.image' => 'الأيقونة يجب أن تكون صورة.',
            'country.sometimes' => 'الدولة مطلوبة.',
            'country.string' => 'الدولة يجب أن تكون نصًا.',
            'country.max' => 'الدولة يجب ألا تتجاوز 255 حرفًا.',
            'state.sometimes' => 'المنطقة مطلوبة.',
            'state.string' => 'المنطقة يجب أن تكون نصًا.',
            'state.max' => 'المنطقة يجب ألا تتجاوز 255 حرفًا.',
            'city.sometimes' => 'المدينة مطلوبة.',
            'city.string' => 'المدينة يجب أن تكون نصًا.',
            'city.max' => 'المدينة يجب ألا تتجاوز 255 حرفًا.',
            'address.sometimes' => 'العنوان مطلوب.',
            'address.string' => 'العنوان يجب أن يكون نصًا.',
            'latitude.numeric' => 'خط العرض يجب أن يكون رقمًا.',
            'longitude.numeric' => 'خط الطول يجب أن يكون رقمًا.',
            'phone.sometimes' => 'رقم الهاتف مطلوب.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصًا.',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 30 حرفًا.',
            'email.sometimes' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
        ];
    }

    public function attributes(): array
    {
        return [
            'site_name' => 'اسم الموقع',
            'logo' => 'الشعار',
            'favicon' => 'الأيقونة',
            'country' => 'الدولة',
            'state' => 'المنطقة',
            'city' => 'المدينة',
            'address' => 'العنوان',
            'latitude' => 'خط العرض',
            'longitude' => 'خط الطول',
            'phone' => 'رقم الهاتف',
            'email' => 'البريد الإلكتروني',
        ];
    }
}
