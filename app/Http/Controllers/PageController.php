<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('welcome', ['name' => 'Tarek']);
    }

    public function ortfluss()
    {
        $orte = ['Bremen', 'Hannover', 'Berlin', 'Göttingen'];
        
        return view('ortfluss', [
            'orte' => $orte,
            'fluesse' => ['Elbe', 'Weser']
        ]);
    }

    public function impressum()
    {
        return view('impressum');
    }

    public function links()
    {
        $links = ['laravel.com', 'laracasts.com', 'php.net'];
        
        return view('links', ['links' => $links]);
    }

    public function namen()
    {
        $vornamen = ['Max', 'Anna', 'Lucas'];
        $nachnamen = ['Mustermann', 'Schmidt', 'Müller'];

        return view('namen', [
            'vornamen' => $vornamen,
            'nachnamen' => $nachnamen
        ]);
    }

    public function fahrplan ()
    {
        return view ('fahrplan');
    }
}
