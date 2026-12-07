@section('titulo', 'Resumen del mes')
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
    $total = collect($datos)->sum('total');
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $anterior = $fechaMes->copy()->subMonthNoOverflow()->toDateString();
    $siguiente = $fechaMes->copy()->addMonthNoOverflow()->toDateString();
@endphp
<div class="container">
    <x-ui.pagina titulo="Resumen de {{ strtolower($tituloMes) }}" subtitulo="Cuotas del mes agrupadas por medio de pago, categoría y tipo."
                 :volver="url('movimientodetalles/mes/' . $periodoMes . '/0')" volver-texto="Cuotas de {{ strtolower($tituloMes) }}">
        <x-slot:acciones>
            <a href="{{ url('movimientodetalles/mesResumen/' . $anterior) }}" class="ui-btn" title="Mes anterior"><i class="fa fa-chevron-left"></i></a>
            <a href="{{ url('movimientodetalles/mesResumen/' . $siguiente) }}" class="ui-btn" title="Mes siguiente"><i class="fa fa-chevron-right"></i></a>
            <a href="{{ url('movimientodetalles/mesEstado/4/' . $periodoMes) }}" class="ui-btn"><i class="fa fa-check-square-o"></i> Confirmados</a>
            <button type="button" class="ui-btn" onclick="window.print()"><i class="fa fa-print"></i></button>
        </x-slot:acciones>

        <div class="ui-kpis ui-kpis--3">
            <div class="ui-kpi ui-kpi--oscuro"><span>Total del mes</span><strong>{{ $clp($total) }}</strong></div>
            <div class="ui-kpi"><span>Tu parte</span><strong>{{ $clp(collect($datos)->sum('user1')) }}</strong></div>
            <div class="ui-kpi"><span>Otros participantes</span><strong>{{ $clp(collect($datos)->sum(fn ($d) => $d->user2 + $d->user3 + $d->user4 + $d->user5)) }}</strong></div>
        </div>

        @include('admin.movimientodetalles._resumen-tabla', ['filas' => $datos, 'titulo' => 'Por medio de pago', 'icono' => 'fa-credit-card', 'columnaTitulo' => 'Medio de pago'])
        @include('admin.movimientodetalles._resumen-tabla', ['filas' => $categorias, 'titulo' => 'Por categoría', 'icono' => 'fa-folder-o', 'columnaTitulo' => 'Categoría'])
        @include('admin.movimientodetalles._resumen-tabla', ['filas' => $tipos, 'titulo' => 'Por tipo de gasto', 'icono' => 'fa-tags', 'columnaTitulo' => 'Tipo de gasto'])
    </x-ui.pagina>
</div>
@endsection
