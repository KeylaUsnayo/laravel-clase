<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(){
        //echo "Hola desde controlador y su comportamiento index";
        return view('inicio.index');
    }

    public function dashboard(){
        //echo "Hola desde controlador y su comportamiento dashboard";
        $datos = [
            'nombre' => 'KeyKey',
            'edad' => 24,
            'ciudad' => 'Caranavi'
        ];
        return view('inicio.dashboard',$datos);
    }

    public function comportamiento1(){
        //echo "Hola desde el controlador InicioController y su comportamiento comportamiento1()";
        return view('inicio.comportamiento1');
    }

    public function comportamiento2(){
        //echo "Hola desde el controlador InicioController y su comportamiento comportamiento2()";
        return view('inicio.comportamiento2');
    }
}
