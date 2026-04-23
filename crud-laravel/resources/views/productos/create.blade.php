@extends('layouts.app')

@section('content')

<form action="{{ route('productos.store') }}" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="descripcion" placeholder="Descripción">
    <input type="text" name="precio" placeholder="Precio">
    <button class="btn btn-success" type="submit">Guardar</button>
</form>

@endsection