<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/cursos', function () {
    $cursos = [
        'Programación',
        'Base de Datos',
        'Redes',
        'Laravel'
    ];

    return view('cursos', compact('cursos'));
});


Route::get('/acerca', function () {
    return view('acerca');
});

