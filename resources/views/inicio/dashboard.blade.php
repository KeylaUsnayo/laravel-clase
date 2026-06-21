@extends('plantilla.master')
@section('contenido')
    <h1>Vista dashboard</h1>
    <h2>Hola, {{ $nombre }} {{ $edad }} {{ $ciudad }}</h2>
    <h3>Hola, {!! $nombre !!} {!! $edad !!} {!! $ciudad !!} </h3>
    <h4>Hola, <?php echo $nombre." - ".$edad." - ".$ciudad; ?></h4>
@endsection
