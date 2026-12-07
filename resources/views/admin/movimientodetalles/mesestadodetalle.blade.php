@section('titulo', 'Cuotas confirmadas')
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
    $medio = \App\Models\MedioPago::where('user_id', auth()->id())->where('id', (int) request()->route('mediopago'))->value('descripcion');
    $estadoRuta = (int) (request()->route('estado') ?? 4);
@endphp
<div class="container">
    <x-ui.pagina :titulo="ucwords($medio ?? 'Medio de pago')" subtitulo="Cuotas confirmadas de {{ strtolower($tituloMes) }}."
                 :volver="url('movimientodetalles/mesEstado/' . $estadoRuta . '/' . $periodoMes)" volver-texto="Confirmados por medio de pago">
        @include('admin.movimientodetalles._resumen-tabla', [
            'filas' => $datos, 'titulo' => 'Cuotas', 'icono' => 'fa-list-ul', 'columnaTitulo' => 'Gasto',
            'enlace' => fn ($f) => url('movimientodetalles/show/' . (int) $f->id),
        ])
    </x-ui.pagina>
</div>
@endsection
