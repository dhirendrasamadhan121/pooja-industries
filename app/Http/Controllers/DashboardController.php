<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Getquote;
use App\Models\Contact;


class DashboardController extends Controller
{
        public function index()
        {
            $getquotes = Getquote::get();
            $contacts = Contact::get();
            return view('dashboard', compact('getquotes', 'contacts'));
        }

        public function getQuoteData()
        {
            $getquotes = Getquote::orderBy('created_at', 'desc')->paginate(10);
            return view('get-quotes.index', compact('getquotes'));
        }

        public function getQuoteView($id)
        {
            $getquote = Getquote::findOrFail($id);
            return view('get-quotes.view-details', compact('getquote'));
        }

        public function contactMessages()
        {
            $contacts = Contact::orderBy('created_at', 'desc')->paginate(10);
            return view('contact-us.index', compact('contacts'));
        }

        public function contactMessagesView($id)
        {
            $contact = Contact::findOrFail($id);
            return view('contact-us.view-details', compact('contact'));
        }
}