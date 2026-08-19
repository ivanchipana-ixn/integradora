<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';

    protected $fillable = [
        'titulo',
        'precio',
    ];
}

Route::get('/libros', function () {

    $libros = Libro::all();

    return view('libros.lista', [
        'libros' => $libros
    ]);

});

Route::get('/libros/nuevo', function () {

    return view('libros.nuevo');

});

Route::post('/libros/nuevo', function () {

    $datos = request()->validate(

        [
            'titulo' => 'required',
            'precio' => 'required|integer',
        ],

        [
            'titulo.required' => 'Falta el título del libro.',
            'precio.required' => 'Falta el precio del libro.',
            'precio.integer' => 'Ese precio no es un número entero.',
        ]

    );


    Libro::create([

        'titulo' => request()->input('titulo'),

        'precio' => request()->input('precio'),

    ]);


    return redirect('/libros');

});