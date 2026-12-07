@section('titulo', 'Nuevo gasto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@include('admin.movimientos._formulario-js')

<div class="container">
    @livewire('admin.movimiento.copiar')
</div>
@endsection
