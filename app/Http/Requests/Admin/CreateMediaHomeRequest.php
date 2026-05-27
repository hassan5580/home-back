<?php

namespace App\Http\Requests\Admin;

class CreateMediaHomeRequest extends BaseAdminRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'video' => ['required', 'file', 'mimes:mp4,webm,ogg,avi,mov,mkv', 'max:4000'], // Max 100MB
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم العنصر مطلوب.',
            'name.string' => 'اسم العنصر يجب أن يكون نصًا.',
            'name.max' => 'اسم العنصر يجب ألا يتجاوز 255 حرفًا.',
            'status.boolean' => 'الحالة يجب أن تكون قيمة منطقية.',
            'video.required' => 'ملف الفيديو مطلوب.',
            'video.file' => 'يجب اختيار ملف فيديو صحيح.',
            'video.mimes' => 'ملف الفيديو يجب أن يكون بصيغة: mp4, webm, ogg, avi, mov, mkv.',
            'video.max' => 'حجم ملف الفيديو لا يجب أن يتجاوز 100MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم العنصر',
            'status' => 'الحالة',
            'video' => 'ملف الفيديو',
        ];
    }
}
