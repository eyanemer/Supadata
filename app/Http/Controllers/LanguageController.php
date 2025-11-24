<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Redirect;

class LanguageController extends Controller
{
    public function changeLanguage($lang)
    {
        // Vérifiez si la langue est prise en charge
        if (in_array($lang, ['en', 'fr'])) {
            // Définissez la langue de l'application
            App::setLocale($lang);

            // Stockez la langue sélectionnée dans la session pour la réutiliser lors des prochaines visites
            session()->put('locale', $lang);
        }

        // Redirigez l'utilisateur vers la page précédente ou la page d'accueil
        return Redirect::back();
    }
}
