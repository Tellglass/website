<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function about(): string
    {
        return view('pages/about', [
            'title' => 'About — Tellglass',
        ]);
    }

    public function contact(): string
    {
        return view('pages/contact', [
            'title'       => 'Contact — Tellglass',
            'submitEmail' => config('Tellglass')->submitEmail,
        ]);
    }
}
