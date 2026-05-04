<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch($lang)
    {
        if (in_array($lang, ['es', 'en'])) {
            session(['applocale' => $lang]);
            session()->save();
            app()->setLocale($lang);
        }
        return redirect()->back();
    }
}
