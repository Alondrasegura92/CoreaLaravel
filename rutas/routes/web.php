<?php

use App\Http\Controllers\ProductosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('informacion');
})->name('inicio');


Route::get('/redirigir', function () {
  return redirect()->route('inicio');
})->name('inicio');

Route::get('/contacto', function () {
  return  "Hola desde contacto";
});


Route::get('/curso/{curso}', function ($curso) {
  return  "Hola desde el curso $curso";
});

Route::get('/curso/{curso}/{categoria}', function ($curso, $categoria) {
  return  "Hola desde el curso $curso de la categoria $categoria";
});


//Proteger con expleción regular 
Route::get('/producto/{id}', function ($id) {
  return "Mostrando producto con ID: $id";
})->where('id', '[0-9]+');

Route::get('/reporte/{mes}', function ($mes) {
  return "Reporte del mes: $mes";
})->where('mes', '[0-9]{2}');


//Helpers

Route::get('/clientes/{id}', function ($id) {
  return "Mostrando el cliente  con ID: $id";
})->whereNumber('id');

Route::get('/saludo', function () {
  return view('saludo');
});

Route::get('/usuario/{nombre}', function ($nombre) {
  return view('usuario', ['nombre' => $nombre]);
});

Route::get('/usuarios/', function () {
  $usuarios = ['pedro', 'maria', 'nestor', 'toño'];

  $producto = (object) ['nombre' => 'laptop', 'precio' => '10,400'];

  return view('usuarios', ['lista' => $usuarios, 'producto' => $producto]);
});

Route::get('/productos', [ProductosController::class, 'index']);
