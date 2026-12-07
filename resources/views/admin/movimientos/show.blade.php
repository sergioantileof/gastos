@section('titulo', 'Movimiento')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $uid = auth()->id();
    $nombre = fn ($modelo, $id) => $modelo::where('user_id', $uid)->where('id', $id)->value('descripcion');
    $meses = ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
    $mes = fn ($f) => $f ? $meses[\Illuminate\Support\Carbon::parse($f)->month - 1] . ' ' . \Illuminate\Support\Carbon::parse($f)->year : 'Indefinido';
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $plazo = (int) $dato->plazo;
    $cuotas = \App\Models\MovimientoDetalle::where('movimiento_id', $dato->id)->where('user_id', $uid)->where('estado_id', '!=', 2);
    $resumen = (clone $cuotas)->selectRaw('COUNT(*) AS n, COALESCE(SUM(total),0) AS total, COALESCE(SUM(CASE WHEN estado_id = 4 THEN total ELSE 0 END),0) AS confirmado')->first();
@endphp
<div class="container">
    <x-ui.pagina :titulo="ucwords($dato->descripcion)" :subtitulo="ucwords($nombre(\App\Models\CategoriaGasto::class, $dato->categoria_gasto_id) ?? 'Movimiento')" :volver="url('movimientos')" volver-texto="Movimientos">
        <x-slot:acciones>
            <a href="{{ url('movimientos/copiar/' . $dato->id) }}" class="ui-btn"><i class="fa fa-clone"></i> Copiar</a>
            <a href="{{ url('movimientos/edit/' . $dato->id) }}" class="ui-btn"><i class="fa fa-pencil"></i> Editar</a>
            <a href="{{ url('movimientodetalles/show/' . $dato->id) }}" class="ui-btn ui-btn--primario"><i class="fa fa-list-ul"></i> Ver cuotas</a>
        </x-slot:acciones>

        <div class="ui-kpis">
            <div class="ui-kpi ui-kpi--oscuro"><span>Total</span><strong>{{ $clp($dato->total) }}</strong><small>{{ $plazo === 0 ? 'Recurrente' : $plazo . ' ' . ($plazo === 1 ? 'cuota' : 'cuotas') }}</small></div>
            <div class="ui-kpi"><span>Cuota mensual</span><strong>{{ $clp($plazo === 0 ? $dato->total : ceil($dato->total / max($plazo, 1))) }}</strong><small>vence el día {{ $dato->dia_vence }}</small></div>
            <div class="ui-kpi"><span>Confirmado</span><strong>{{ $clp($resumen->confirmado) }}</strong>
                <div class="ui-barra"><div style="width: {{ $resumen->total > 0 ? round($resumen->confirmado / $resumen->total * 100) : 0 }}%"></div></div>
                <small>de {{ $clp($resumen->total) }} en {{ $resumen->n }} cuotas</small></div>
            <div class="ui-kpi"><span>Período</span><strong style="font-size:18px">{{ $mes($dato->periodo_inicio) }} → {{ $mes($dato->periodo_termino) }}</strong></div>
        </div>

        <x-ui.panel titulo="Detalle" icono="fa-file-text-o">
            <div class="ui-panel-cuerpo">
                <dl class="ui-datos">
                    <x-ui.dato etiqueta="Estado"><x-ui.estado :id="$dato->estado_id" /></x-ui.dato>
                    <x-ui.dato etiqueta="Fecha del gasto">{{ $dato->fecha ? \Illuminate\Support\Carbon::parse($dato->fecha)->format('d-m-Y') : '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Tipo de gasto">{{ ucwords($nombre(\App\Models\TipoGasto::class, $dato->tipo_gasto_id) ?? '—') }}</x-ui.dato>
                    <x-ui.dato etiqueta="Categoría">{{ ucwords($nombre(\App\Models\CategoriaGasto::class, $dato->categoria_gasto_id) ?? '—') }}</x-ui.dato>
                    <x-ui.dato etiqueta="Proveedor">{{ ucwords($nombre(\App\Models\Proveedore::class, $dato->proveedor_id) ?? '—') }}</x-ui.dato>
                    <x-ui.dato etiqueta="Medio de pago">{{ ucwords($nombre(\App\Models\MedioPago::class, $dato->medio_pago_id) ?? '—') }}</x-ui.dato>
                    <x-ui.dato etiqueta="Creado">{{ optional($dato->created_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Actualizado">{{ optional($dato->updated_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                </dl>
            </div>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
