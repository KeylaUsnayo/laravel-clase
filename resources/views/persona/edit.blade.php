@extends('plantilla.master')

@section('contenido')
    <h1>Create Persona</h1>
    <form action="{{ route('persona.actualizar', $persona->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $persona->nombre }}" required>
        </div>
        <div class="mb-3">
            <label for="paterno" class="form-label">Apellido Paterno</label>
            <input type="text" class="form-control" id="paterno" name="paterno" value="{{ $persona->paterno }}" required>
        </div>
        <div class="mb-3">
            <label for="materno" class="form-label">Apellido Materno</label>
            <input type="text" class="form-control" id="materno" name="materno" value="{{ $persona->materno }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
@endsection
