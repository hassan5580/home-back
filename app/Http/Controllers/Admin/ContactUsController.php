<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ContactUsRequest;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Throwable;

class ContactUsController extends AdminController
{
    public function index()
    {
        $contacts = Contact::query()->latest()->paginate(15);
        return view('admins.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        if ($contact->status === 'pending') {
            $contact->forceFill(['status' => 'read'])->save();
            $contact->refresh();
        }

        return view('admins.contacts.show', compact('contact'));
    }

    public function store(ContactUsRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                Contact::query()->create([
                    'name' => $request->validated()['name'],
                    'email' => $request->validated()['email'],
                    'phone' => $request->validated()['phone'] ?? null,
                    'subject' => $request->validated()['subject'] ?? null,
                    'message' => $request->validated()['message'],
                    'status' => 'pending',
                    'amount' => null,
                    'carton_type' => null,
                    'print_type' => null,
                ]);
            });

            Session::flash('success', 'تم إرسال الرسالة بنجاح');

            return redirect()->back();
        } catch (Throwable $throwable) {
            report($throwable);

            Session::flash('error', 'حدث خطأ أثناء تنفيذ العملية');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(Contact $contact)
    {
        try {
            DB::transaction(function () use ($contact) {
                $contact->delete();
            });

            return $this->successRedirect('تم حذف الرسالة بنجاح', 'admin.contacts.index');
        } catch (Throwable $throwable) {
            report($throwable);

            return $this->errorBack('حدث خطأ أثناء تنفيذ العملية');
        }
    }
}



