<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'name' => 'أحمد علي',
                'email' => 'ahmed@example.com',
                'phone' => '+201000000001',
                'subject' => 'استفسار عن الأسعار',
                'company_name' => 'شركة علي للتجارة',
                'message' => 'أرغب في معرفة أسعار المنتجات المتاحة وطريقة الشحن.',
                'status' => 'pending',
            ],
            [
                'name' => 'سارة محمد',
                'email' => 'sara@example.com',
                'phone' => '+201000000002',
                'subject' => 'طلب عرض سعر',
                'company_name' => 'شركة محمد للتوريدات',
                'message' => 'هل يمكن إرسال عرض سعر للطلبات الكبيرة؟',
                'status' => 'read',
            ],
            [
                'name' => 'عمر حسن',
                'email' => 'omar@example.com',
                'phone' => '+201000000003',
                'subject' => 'تعديل على الطلب',
                'company_name' => 'شركة حسن للتصنيع',
                'message' => 'أحتاج تعديل المقاس قبل الشحن النهائي.',
                'status' => 'read',
            ],
            [
                'name' => 'منى عادل',
                'email' => 'mona@example.com',
                'phone' => null,
                'subject' => 'خدمة العملاء',
                'company_name' => 'شركة عادل للخدمات',
                'message' => 'يرجى التواصل معي لمعرفة تفاصيل التعاقد الشهري.',
                'status' => 'pending',
            ],
        ];

        $now = now();

        foreach ($contacts as $index => $contact) {
            Contact::query()->updateOrCreate(
                ['email' => $contact['email'], 'subject' => $contact['subject']],
                $contact + ['created_at' => $now->copy()->subDays($index + 1), 'updated_at' => $now->copy()->subDays($index + 1)]
            );
        }
    }
}


