@extends('layouts.app')

@section('content')

<form action="{{ route('productos.update', $producto->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="nombre" value="{{ $producto->nombre }}">
    <input type="text" name="descripcion" value="{{ $producto->descripcion }}">
    <input type="text" name="precio" value="{{ $producto->precio }}">
    <button class="btn btn-success" type="submit">Actualizar</button>
</form>

@endsection