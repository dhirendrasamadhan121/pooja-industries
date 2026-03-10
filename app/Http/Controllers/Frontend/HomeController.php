<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }

    // About
    public function about()
    {
        return view('frontend.abouts.index');
    }

    public function certifications()
    {
        return view('frontend.abouts.certifications');
    }



    // Our Works
    public function pmfms()
    {
        return view('frontend.ourworks.PMFME');
    }
    public function pmksy()
    {
        return view('frontend.ourworks.PMKSY');
    }
    public function livelihood()
    {
        return view('frontend.ourworks.livelihood');
    }
    public function gemSupply()
    {
        return view('frontend.ourworks.gem-supply');
    }

    // Blog
    public function blog()
    {
        return view('frontend.blog');
    }

    // Gallery
    public function photo()
    {
        return view('frontend.gallery.photo');
    }

    public function media()
    {
        return view('frontend.gallery.media');
    }

    public function video()
    {
        return view('frontend.gallery.video');
    }

   
}
