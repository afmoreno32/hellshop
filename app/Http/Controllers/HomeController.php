<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index():View{
        return view('index');
        // 1.cunsultar base de datos
        // 2.logica de programacion
        // 3.validar data de una request

    }
}
