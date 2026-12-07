{{--
    Tabla de resumen por grupo (medio de pago, categoría, tipo…) con barra de participación.
    Variables: $filas (descripcion, total, user1..user5), $titulo, $icono, $nombres,
               $enlace (opcional: fn ($fila) => url) y $columnaTitulo.
--}}
@php
    $filas = collect($filas);
    $totalGrupo = (float) $filas->sum('total');
    $conMontos = collect([2, 3, 4, 5])->filter(fn ($u) => $filas->sum("user{$u}") > 0)->values();
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $enlace = $enlace ?? null;
@endphp
<x-ui.panel :titulo="$titulo" :icono="$icono">
    <x-slot:herramientas><span class="ui-conteo">{{ $filas->count() }} · <strong>{{ $clp($totalGrupo) }}</strong></span></x-slot:herramientas>
    @if($filas->isEmpty())
        <x-ui.vacio icono="{{ $icono }}" titulo="Sin datos"></x-ui.vacio>
    @else
        <div class="ui-tabla-wrap">
            <table class="ui-tabla ui-tabla--tarjetas" data-ui-tabla-simple>
                <thead>
                <tr>
                    <th>{{ $columnaTitulo }}</th>
                    <th class="num">Monto</th>
                    <th style="width:22%">Participación</th>
                    <th class="num">{{ $nombres[1] }}</th>
                    @foreach($conMontos as $u)
                        <th class="num">{{ $nombres[$u] }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @foreach($filas->sortByDesc('total') as $f)
                    @php $porcentaje = $totalGrupo > 0 ? (float) $f->total / $totalGrupo * 100 : 0; @endphp
                    <tr>
                        <td class="ui-celda-principal">
                            @if($enlace)
                                <a href="{{ $enlace($f) }}" class="ui-principal">{{ ucwords($f->descripcion ?? 'Sin asignar') }}</a>
                            @else
                                <span class="ui-principal">{{ ucwords($f->descripcion ?? 'Sin asignar') }}</span>
                            @endif
                        </td>
                        <td data-label="Monto" class="num"><strong>{{ $clp($f->total) }}</strong></td>
                        <td data-label="Participación">
                            <div style="display:flex;align-items:center;gap:8px">
                                <div class="ui-barra" style="flex:1;margin:0"><div style="width: {{ round($porcentaje, 1) }}%"></div></div>
                                <small style="color:var(--tenue);width:42px;text-align:right">{{ number_format($porcentaje, 0) }}%</small>
                            </div>
                        </td>
                        <td data-label="{{ $nombres[1] }}" class="num">{{ $clp($f->user1) }}</td>
                        @foreach($conMontos as $u)
                            <td data-label="{{ $nombres[$u] }}" class="num">{{ $clp($f->{"user$u"}) }}</td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="num">{{ $clp($totalGrupo) }}</td>
                    <td></td>
                    <td class="num">{{ $clp($filas->sum('user1')) }}</td>
                    @foreach($conMontos as $u)
                        <td class="num">{{ $clp($filas->sum("user$u")) }}</td>
                    @endforeach
                </tr>
                </tfoot>
            </table>
        </div>
    @endif
</x-ui.panel>
