<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Getquote;
use App\Models\Contact;

class GetquoteController extends Controller
{
    public function contact()
    {
        return view('frontend.contact');
    }

    public function contactStore(Request $request)
    {
        // return $request->all();
        request()->validate([
            'name' => 'required',
            'email' => 'required|email',
            'contact_number' => 'required',
            'message_subject' => 'required',
            'message' => 'required'
        ]);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->contact_number,
            'subject' => $request->message_subject ?? null,
            'message' => $request->message ?? null,
        ]);
        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    public function getQuote()
    {
        return view('frontend.get-quote');
    }

    public function getQuoteStore(Request $request)
    {

    // return $request->all();
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'contact_number' => 'required'
        ]);

        // GetQuote::create($request->all());

        Getquote::create([
            'name' => $request->name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'message_subject' => $request->message_subject ?? null,
            'district' => $request->district ?? null,
            'product' => $request->product ?? null,
            'preferred_timeline' => $request->preferred_timeline ?? null,
            'message' => $request->message ?? null,
        ]);

        return redirect()->back()->with('success', 'Your get quote request has been submitted successfully!');
    }
}