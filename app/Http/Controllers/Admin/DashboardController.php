<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $messages = Contact::latest()->get();
        return view('admin.admin', compact('messages'));
    }
}