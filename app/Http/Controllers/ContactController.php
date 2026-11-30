<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    \App\Models\Contact::create($validated);

    return redirect()->to(url('/#contact'))->with('success', 'Pesan kamu berhasil dikirim! Terima kasih sudah menghubungi.');
}
}