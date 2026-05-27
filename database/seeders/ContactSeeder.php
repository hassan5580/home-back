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
                'name' => 'Ahmed Ali',
                'email' => 'ahmed@example.com',
                'phone' => '+201000000001',
                'subject' => 'استفسار عن الأسعار',
                'message' => 'أرغب في معرفة أسعار المنتجات المتاحة وطريقة الشحن.',
                'status' => 'pending',
                'amount' => null,
                'carton_type' => null,
                'print_type' => null,
            ],
            [
                'name' => 'Sara Mohamed',
                'email' => 'sara@example.com',
                'phone' => '+201000000002',
                'subject' => 'طلب عرض سعر',
                'message' => 'هل يمكن إرسال عرض سعر للطلبات الكبيرة؟',
                'status' => 'read',
                'amount' => '5000',
                'carton_type' => 'Double Wall',
                'print_type' => 'Full Color',
            ],
            [
                'name' => 'Omar Hassan',
                'email' => 'omar@example.com',
                'phone' => '+201000000003',
                'subject' => 'تعديل على الطلب',
                'message' => 'أحتاج تعديل المقاس قبل الشحن النهائي.',
                'status' => 'read',
                'amount' => '1200',
                'carton_type' => 'Single Wall',
                'print_type' => 'Logo Only',
            ],
            [
                'name' => 'Mona Adel',
                'email' => 'mona@example.com',
                'phone' => null,
                'subject' => 'خدمة العملاء',
                'message' => 'يرجى التواصل معي لمعرفة تفاصيل التعاقد الشهري.',
                'status' => 'pending',
                'amount' => null,
                'carton_type' => null,
                'print_type' => null,
            ],
        ];

        foreach ($contacts as $index => $contact) {
            Contact::query()->updateOrCreate(
                ['email' => $contact['email'], 'subject' => $contact['subject']],
                $contact + ['created_at' => now()->subDays($index + 1), 'updated_at' => now()->subDays($index + 1)]
            );
        }
    }
}


