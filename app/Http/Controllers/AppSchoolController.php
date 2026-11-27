<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Authenticated office app (sidebar + topbar), gated by auth.mock. */
class AppSchoolController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function students(): View
    {
        return view('pages.app.students', ['pageTitle' => 'Alunos']);
    }

    public function classes(): View
    {
        return view('pages.app.classes', ['pageTitle' => 'Turmas']);
    }

    public function grades(): View
    {
        return view('pages.app.grades', ['pageTitle' => 'Notas & Boletim']);
    }

    public function attendance(): View
    {
        return view('pages.app.attendance', ['pageTitle' => 'Frequência']);
    }

    public function teachers(): View
    {
        return view('pages.app.teachers', ['pageTitle' => 'Professores']);
    }

    public function finance(): View
    {
        return view('pages.app.finance', ['pageTitle' => 'Financeiro']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
