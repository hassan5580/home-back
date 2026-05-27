<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends AdminController
{
    public function index()
    {
        $products = Product::count();
        $contacts = Contact::count();
        $unread_contacts = Contact::where('status', 'pending')->count();
        return view('admins.dashboard' , compact('products' , 'contacts' , 'unread_contacts'));
    }
}


