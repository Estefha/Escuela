<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EscuelaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('Cursos', function(){
    return "hola desde la pagina Escuela";
});

Route::resource('Alumnos', EscuelaController::class);

Route::get('/cursos', function(){
    return view('cursos');
});