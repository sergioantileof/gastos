@section('titulo', 'Detalle Movimientos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    @livewire('admin.movimiento-detalle.mes', [
        'periodo' => $periodo,
        'estado' => $estado ?? 0,
        'filtroTipo' => $filtroTipo ?? null,
        'filtroId' => $filtroId ?? null,
    ])
</div>
@endsection
