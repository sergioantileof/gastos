@section('titulo', 'Confirmados por medio de pago')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
{{-- Encabezado del mes (en línea: las variables de un @include no vuelven a esta vista). --}}
@php
    $mesesNombres = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $fechaMes = \Illuminate\Support\Carbon::parse($periodo);
    $tituloMes = ucfirst($mesesNombres[$fechaMes->month - 1]) . ' ' . $fechaMes->year;
    $periodoMes = $fechaMes->startOfMonth()->toDateString();
@endphp
@php
    $nombres = \App\Support\Participantes::nombres(auth()->user());
    $estadoRuta = (int) (request()->route('estado') ?? 4);
@endphp
<div class="container">
    <x-ui.pagina titulo="Confirmados de {{ strtolower($tituloMes) }}" subtitulo="Cuotas confirmadas agrupadas por medio de pago. Haz clic en uno para ver sus cuotas."
                 :volver="url('movimientodetalles/mes/' . $periodoMes . '/0')" volver-texto="Cuotas de {{ strtolower($tituloMes) }}">
        <x-slot:acciones>
            <a href="{{ url('movimientodetalles/mesResumen/' . $periodoMes) }}" class="ui-btn"><i class="fa fa-pie-chart"></i> Resumen</a>
        </x-slot:acciones>
        @include('admin.movimientodetalles._resumen-tabla', [
            'filas' => $datos, 'titulo' => 'Por medio de pago', 'icono' => 'fa-credit-card', 'columnaTitulo' => 'Medio de pago',
            'enlace' => fn ($f) => url('movimientodetalles/mesEstadoDetalle/' . $estadoRuta . '/' . (int) $f->id . '/' . $periodoMes),
        ])
    </x-ui.pagina>
</div>
@endsection
