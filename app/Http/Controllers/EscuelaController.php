<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Escuela;

class EscuelaController extends Controller
{
    public function index()
    {
    $alumnos = Escuela::all();

    return view('curso.index', compact('alumnos'));
    }
}
