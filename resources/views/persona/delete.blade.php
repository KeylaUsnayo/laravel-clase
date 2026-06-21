@extends('plantilla.master')

@section('contenido')
    <h1>Eliminar Persona</h1>
    <p>¿Está seguro de que desea eliminar a {{ $persona->nombre }} {{ $persona->paterno }} {{ $persona->materno }}?</p>
    <form action="{{ route('persona.eliminar', $persona->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Eliminar</button>
    </form>
@endsection
