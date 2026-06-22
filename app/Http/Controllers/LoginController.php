<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        //echo Hash::make('12345678');
        return view('login.index');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'clave' => 'required',
        ]);

        $credenciales = [
            'nombre' => $request->input('nombre'),
            'password' => $request->input('clave'),
        ];
        //dd($credenciales);
        //exit;

        if(Auth::attempt($credenciales)) {
            echo "Login exitoso";
            //return redirect()->intended('dashboard');
        } else {
            echo "Credenciales incorrectas";
            //return back()->withErrors(['mensaje' => 'Credenciales incorrectas']);
        }
        echo "Fin";
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }

    public function dashboard()
    {
        $usuario = Auth::user();
        $datos = [
            'nombre' => $usuario->nombre,
        ];
        return view('login.dashboard',$datos);
    }
}
