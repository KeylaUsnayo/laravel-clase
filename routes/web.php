<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\LoginController;

//**PRUEBAS DE RUTAS */
Route::get('/', function () {
    //return view('welcome');
    echo "Hola Mundo";
});

Route::get('/saludo', function () {
        echo "Hola Mundo desde la ruta saludo";
    }
);

Route::get('/saludo/{nombre}', function ($nombre) {
        echo "Hola $nombre";
    }
);

Route::get('/suma/{a}/{b}', function ($a,$b) {
        $c = $a + $b;
        echo "La suma de $a y $b es: $c";
    }
);
//----------------------------------------------------
//----------------------------------------------------
//----------------------------------------------------
Route::get('index', [InicioController::class, 'index']);
Route::get('dashboard', [InicioController::class, 'dashboard']);
Route::get('comp1', [InicioController::class, 'comportamiento1']);
Route::get('comp2', [InicioController::class, 'comportamiento2']);

//----------------------------------------------------
Route::get('persona/index', [PersonaController::class, 'index'])->middleware('verificar');Route::get('persona/create', [PersonaController::class, 'create']);
Route::post('persona/store', [PersonaController::class, 'store'])->name('persona.crear');

Route::get('persona/edit/{id}', [PersonaController::class, 'edit'])->name('persona.editar');
Route::put('persona/update/{id}', [PersonaController::class, 'update'])->name('persona.actualizar');

Route::get('persona/deleteconfirm/{id}', [PersonaController::class, 'deleteconfirm'])->name('persona.eliminarconfirm');
Route::delete('persona/delete/{id}', [PersonaController::class, 'delete'])->name('persona.eliminar');

//------------------------------------------------------
Route::get('usuario/login', [UsuarioController::class, 'login']);
Route::post('usuario/processlogin', [UsuarioController::class, 'processLogin'])->name('usuario.procesarlogin');
Route::get('usuario/logout', [UsuarioController::class, 'logout'])->name('usuario.logout');
//------------------------------------------------------

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/dashboard', [LoginController::class, 'dashboard'])->middleware('auth')->name('dashboard');
