@section('titulo', 'Detalle Movimientos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    @livewire('admin.movimiento-detalle.mes', ['periodo' => $periodo, 'estado' => $estado])
</div>
@endsection