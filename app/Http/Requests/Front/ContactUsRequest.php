<?php

namespace App\Http\Requests\Front;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContactUsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:30'],
            'phone' => ['required', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string' , "max:2500"],
            'company_name' => ['required' , 'string' , 'max:50']
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'الاسم يجب أن يكون نصًا.',
            'name.max' => 'الاسم يجب ألا يتجاوز 30 حرفًا.',

            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'email.max' => 'البريد الإلكتروني يجب ألا يتجاوز 30 حرفًا.',

            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصًا.',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 30 حرفًا.',

            'subject.required' => 'الموضوع مطلوب.',
            'subject.string' => 'الموضوع يجب أن يكون نصًا.',
            'subject.max' => 'الموضوع يجب ألا يتجاوز 30 حرفًا.',

            'company_name.required' => 'الموضوع مطلوب.',
            'company_name.string' => 'الموضوع يجب أن يكون نصًا.',
            'company_name.max' => 'الموضوع يجب ألا يتجاوز 30 حرفًا.',

//            'amount.required' => 'الكمية مطلوبة.',
//            'amount.string' => 'الكمية يجب أن تكون نصًا.',
//            'amount.max' => 'الكمية يجب ألا تتجاوز 255 حرفًا.',
//
//            'carton_type.required' => 'نوع الكرتون مطلوب.',
//            'carton_type.string' => 'نوع الكرتون يجب أن يكون نصًا.',
//            'carton_type.max' => 'نوع الكرتون يجب ألا يتجاوز 255 حرفًا.',
//
//            'print_type.required' => 'نوع الطباعة مطلوب.',
//            'print_type.string' => 'نوع الطباعة يجب أن يكون نصًا.',
//            'print_type.max' => 'نوع الطباعة يجب ألا يتجاوز 255 حرفًا.',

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
            'company_name' => 'اسم الشركه',
            'message' => 'الرسالة',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        if (request()->expectsJson()) {
            $response = response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()->messages()
            ], 422);

            throw new HttpResponseException($response);
        }
    }
}