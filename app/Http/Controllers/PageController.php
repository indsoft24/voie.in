<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function careers()
    {
        return view('pages.careers');
    }

    public function faqs()
    {
        return view('pages.faqs');
    }

    public function catalogue()
    {
        return view('pages.catalogue');
    }

    public function media()
    {
        return view('pages.media');
    }

    public function warranty()
    {
        return view('pages.warranty');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function shipping()
    {
        return view('pages.shipping');
    }

    public function returns()
    {
        return view('pages.returns');
    }

    public function installationVideos()
    {
        return view('pages.installation-videos');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function dealership()
    {
        return view('pages.dealership');
    }

    public function plumberRegistration()
    {
        return view('pages.plumber-registration');
    }

    public function registerComplaint()
    {
        return view('pages.register-complaint');
    }

    public function warrantyRegistration()
    {
        return view('pages.warranty-registration');
    }
}
