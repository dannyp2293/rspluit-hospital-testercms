<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocalizationController extends Controller
{
    public function setLocalization($lang)
    {
        if (in_array($lang, ['id', 'en']))
        {
            App::setLocale($lang);
            $countryName = $lang == 'id' ? 'Indonesia' : 'English';
            Session::put('locale', $lang);
            Session::put('countryName', $countryName);
        }

        return back();
    }
}
