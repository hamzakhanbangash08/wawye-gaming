<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * Display the about page
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display all services page
     */
    public function allServices()
    {
        return view('services.all');
    }

    /**
     * Display the rug cleaning service page (main service page)
     */
    public function rugCleaning()
    {
        return view('services.rug-cleaning');
    }

    /**
     * Display carpet cleaning page
     */
    public function carpet()
    {
        return view('services.carpet');
    }

    /**
     * Display upholstery cleaning page
     */
    public function upholstery()
    {
        return view('services.upholstery');
    }

    /**
     * Display blinds cleaning page
     */
    public function blinds()
    {
        return view('services.blinds');
    }
}

