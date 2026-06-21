@extends('plantilla.master')

@section('contenido')
    <h1>Vista Index Persona</h1>
    <ul>
        @foreach ($personas as $d)
            <li>
                {{ $d->nombre }} {{ $d->paterno }} {{ $d->materno }}&nbsp;
                <a href="{{ route('persona.editar', $d->id) }}" class="btn btn-primary">Editar</a>&nbsp;
                <a href="{{ route('persona.eliminarconfirm', $d->id) }}" class="btn btn-danger">Eliminar</a>
            </li>
        @endforeach

        <!--esto es para mostrar las personas con la encriptacion-->
        {{--@foreach ($per as $d)
            <li>
                {{ $d['nombre'] }} {{ $d['paterno'] }} {{ $d['materno'] }}
                <a href="{{ route('persona.editar', $d['id_encriptado']) }}" class="btn btn-primary">Editar</a>
            </li>
        @endforeach--}}
    </ul>
@endsection
