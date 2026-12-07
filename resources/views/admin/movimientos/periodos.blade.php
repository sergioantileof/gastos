@section('titulo', 'Movimientos Períodos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    @livewire('admin.movimiento.periodos')
</div>
@endsection
