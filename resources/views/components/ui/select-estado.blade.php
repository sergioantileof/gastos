@props(['valor' => null, 'nombre' => 'estado_id', 'excluir' => []])
{{-- Estado como botones de opción. --}}
@php
    $lista = once(fn () => \Illuminate\Support\Facades\DB::table('estados')->orderBy('id')->get(['id', 'descripcion']));
    $actual = old($nombre, $valor);
@endphp
<div class="ui-segmento" role="radiogroup">
    @foreach($lista as $e)
        @continue(in_array($e->id, $excluir))
        <label>
            <input type="radio" name="{{ $nombre }}" value="{{ $e->id }}" @checked((string) $actual === (string) $e->id) required>
            <span>{{ ucwords($e->descripcion) }}</span>
        </label>
    @endforeach
</div>
