<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'title' => 'Welcome to Ednascorner Travels',
            'description' => 'Your trusted travel agency offering flights, hotels, visas, and vacation packages across Nigeria and worldwide.'
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'title' => 'About Ednascorner Travels',
            'description' => 'Learn more about Ednascorner Travels, dedicated to providing seamless travel solutions for Nigerian and foreign clients.'
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'title' => 'Contact Us - Ednascorner Travels',
            'description' => 'Get in touch with Ednascorner Travels for inquiries about flights, hotels, visas, and travel packages.'
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'title' => 'Our Services - Ednascorner Travels',
            'description' => 'Explore our wide range of travel services including flight bookings, hotel reservations, visa assistance, and vacation planning.'
        ]);
    }

    public function packages()
    {
        return view('pages.packages', [
            'title' => 'Travel Packages - Ednascorner Travels',
            'description' => 'Discover exciting travel packages to destinations like Egypt, the UK, Canada, and more.'
        ]);
    }
}
