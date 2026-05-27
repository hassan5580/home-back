<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Support\Facades\DB;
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



