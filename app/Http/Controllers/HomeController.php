<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Muestra la página de inicio de la aplicación.
     */
    public function index(): View
    {
        return view('home');
    }
}
