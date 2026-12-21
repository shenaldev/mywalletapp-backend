<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class FrontendController extends Controller
{
    public function index(): View
    {
        return view('app');
    }

    public function terms_conditions(): View
    {
        return view('pages.terms-conditions');
    }

    public function privacy_policy(): View
    {
        return view('pages.privacy-policy');
    }
}
