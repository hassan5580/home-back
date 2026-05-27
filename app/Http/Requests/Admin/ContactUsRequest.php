<?php

namespace App\Http\Requests\Admin;

class ContactUsRequest extends BaseAdminRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'string', 'max:255'],
            'carton_type' => ['required', 'string', 'max:255'],
            'print_type' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'الاسم يجب أن يكون نصًا.',
            'name.max' => 'الاسم يجب ألا يتجاوز 255 حرفًا.',

            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'email.max' => 'البريد الإلكتروني يجب ألا يتجاوز 255 حرفًا.',

            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصًا.',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 30 حرفًا.',

            'subject.required' => 'الموضوع مطلوب.',
            'subject.string' => 'الموضوع يجب أن يكون نصًا.',
            'subject.max' => 'الموضوع يجب ألا يتجاوز 255 حرفًا.',

            'amount.required' => 'الكمية مطلوبة.',
            'amount.string' => 'الكمية يجب أن تكون نصًا.',
            'amount.max' => 'الكمية يجب ألا تتجاوز 255 حرفًا.',

            'carton_type.required' => 'نوع الكرتون مطلوب.',
            'carton_type.string' => 'نوع الكرتون يجب أن يكون نصًا.',
            'carton_type.max' => 'نوع الكرتون يجب ألا يتجاوز 255 حرفًا.',

            'print_type.required' => 'نوع الطباعة مطلوب.',
            'print_type.string' => 'نوع الطباعة يجب أن يكون نصًا.',
            'print_type.max' => 'نوع الطباعة يجب ألا يتجاوز 255 حرفًا.',

            'message.required' => 'الرسالة مطلوبة.',
            'message.string' => 'الرسالة يجب أن تكون نصًا.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'الاسم',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'subject' => 'الموضوع',
            'amount' => 'الكمية',
            'carton_type' => 'نوع الكرتون',
            'print_type' => 'نوع الطباعة',
            'message' => 'الرسالة',
        ];
    }
}