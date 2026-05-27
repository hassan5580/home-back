<?php

namespace App\Http\Controllers\Api\Contact;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\ContactUsRequest;
use App\Models\Contact;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    use ApiResponse;

    public function store(ContactUsRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                Contact::query()->create([
                    'name' => $request->validated()['name'],
                    'email' => $request->validated()['email'],
                    'phone' => $request->validated()['phone'] ?? null,
                    'subject' => $request->validated()['subject'] ?? null,
                    'company_name' => $request->validated()['company_name'] ?? null,
                    'message' => $request->validated()['message'],
                    'status' => 'pending',
                ]);
            });
            return $this->apiresponse('تم ارسال الرساله بنجاح', 201, true);


        } catch (\Throwable $throwable) {
            return $this->apiresponse('الرجاء المحاوله مره اخرى', 400, false);
        }
    }
}
