<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;

//para encriptar las IDs en editar o eliminar
use Illuminate\Support\Facades\Crypt;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();//Select * from personas

        /*
        para recuperar o copiar lo que nos devuelve la bd, para que este protegida la ID

        $per = array();
        foreach ($personas as $d) {
            $per[] = [
                'id' => $d->id,
                'nombre' => $d->nombre,
                'paterno' => $d->paterno,
                'materno' => $d->materno,
                'id_encriptado' => Crypt::encryptString($d->id)
            ];
        }
        */

        /* para ver que nos esta devolviendo la bd
        echo "<pre>";
        print_r($personas->toArray());
        echo "</pre>";
        */

        $datos = [
            'personas' => $personas,
            //'per' => $per
        ];
        return view('persona.index', $datos);
    }

    public function create()
    {
        return view('persona.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:60',
            'paterno' => 'required|string|max:40',
            'materno' => 'required|string|max:40'
        ]);
        Persona::create($request->all());
        echo "Persona creada correctamente";

        /*
        Persona::create([
            'nombre' => $request->input('nombre'),
            'paterno' => $request->input('paterno'),
            'materno' => $request->input('materno')
        ]);
        */
        /*
        $persona = new Persona();
        $persona->nombre = $request->input('nombre');
        $persona->paterno = $request->input('paterno');
        $persona->materno = $request->input('materno');
        $persona->save();

        return redirect()->route('persona.index');
        */
    }

    public function edit($id)
    {
        //esto es para descencriptar la ID
        //$id = Crypt::decryptString($id);

        $persona = Persona::find($id);
        if (!$persona) {
            echo "Persona no encontrada";
            return;
        }

        $datos = [
            'persona' => $persona
        ];
        return view('persona.edit', $datos);
    }
    public function update(Request $request, $id){
        $request->validate([
            'nombre' => 'required|string|max:60',
            'paterno' => 'required|string|max:40',
            'materno' => 'required|string|max:40'
        ]);

        $persona = Persona::find($id);
        if (!$persona) {
            echo "Persona no encontrada";
            return;
        }
        //update personas set nombre = '', paterno = '', materno = '' where id = $id
        $persona->update($request->all());
        echo "Persona actualizada correctamente";
    }

    public function deleteconfirm($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            echo "Persona no encontrada";
            return;
        }
        $datos = [
            'persona' => $persona
        ];
        return view('persona.delete', $datos);
    }

    public function delete($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            echo "Persona no encontrada";
            return;
        }
        $persona->delete();
        echo "Persona eliminada correctamente";
    }
}
