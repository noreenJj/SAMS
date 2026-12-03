<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        $supported = config('locales.supported', ['en', 'sw']);

        if (! in_array($locale, $supported, true)) {
            abort(400, 'Unsupported locale.');
        }

        session(['locale' => $locale]);
        app()->setLocale($locale);

        return redirect()->back();
    }
}