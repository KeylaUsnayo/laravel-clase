@extends('plantilla.master')

@section('contenido')
    <h1>Bienvenido al sistema de ... Dashboard</h1>
    <p>
        Usuario {{ $nombre }} autenticado correctamente.
    </p>
    <form action="/logout" method="POST">
        @csrf
        @method('POST')
        <button type="submit" class="btn btn-primary">Cerrar Sesión</button>
    </form>
@endsection
