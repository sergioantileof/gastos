@section('titulo', 'Copiar Movimiento')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@include('admin.movimientos._formulario-js')

<div class="container">
    @livewire('admin.movimiento.copiar', ['movimiento' => $id])
</div>

@endsection
