<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

abstract class AdminController extends Controller
{
    protected function successRedirect(string $message, string $routeName, array $parameters = []): RedirectResponse
    {
        Session::flash('success', $message);

        return redirect()->route($routeName, $parameters);
    }

    protected function errorBack(string $message): RedirectResponse
    {
        Session::flash('error', $message);

        return back()->withInput();
    }
}


