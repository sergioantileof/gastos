@props(['id', 'texto' => null])
@php
    // Nombres de estados (una consulta por petición) y color por id.
    $nombres = once(fn () => \Illuminate\Support\Facades\DB::table('estados')->pluck('descripcion', 'id'));
    $color = [1 => 'verde', 2 => 'rojo', 3 => 'ambar', 4 => 'azul'][(int) $id] ?? 'gris';
@endphp
<span {{ $attributes->merge(['class' => 'ui-estado ' . $color]) }}>{{ ucwords($texto ?? ($nombres[$id] ?? '—')) }}</span>
