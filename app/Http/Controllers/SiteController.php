<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Public marketing site (navbar + footer). */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function courses(): View
    {
        return view('pages.courses', ['pageTitle' => 'Níveis & Cursos']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
