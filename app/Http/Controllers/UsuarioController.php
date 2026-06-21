<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Session;

class UsuarioController extends Controller
{
    //
    public function login()
    {
        //echo sha1('12345678'); para encriptar jeje
        return view('usuario.login');
    }

    public function processLogin(Request $request)
    {
            $request->validate([
                'nombre' => 'required',
                'clave' => 'required'
            ]);

            $nombre = $request->input('nombre');
            $clave = sha1($request->input('clave'));
            $data = Usuario::where(['nombre'=>$nombre, 'clave' => $clave])->first();
            if($data != null){

                $data_session = [
                    'id_usuario' => $data->id,
                    'nombre' => $data->nombre,
                    'mensaje' => 'Logueado'
                ];
                Session::put('data_session', $data_session);
                echo "Usuario logueado correctamente";
                //return redirect('dashboard');
            }else{
                echo "Usuario o clave incorrectos";
            }
    }

    public function logout(Request $request)
    {
        Session::flush();
        return redirect('/');
    }
}
