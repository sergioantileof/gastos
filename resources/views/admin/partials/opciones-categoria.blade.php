{{-- <option> de categorías agrupadas según el tipo elegido (App\Support\CategoriasPorTipo::grupos). --}}
@foreach($grupos as $etiqueta => $categorias)
    @if($etiqueta !== '')<optgroup label="{{ $etiqueta }}">@endif
    @foreach($categorias as $op)
        <option value="{{ $op->id }}" @selected((string) $seleccionada === (string) $op->id)>{{ ucwords($op->descripcion) }}</option>
    @endforeach
    @if($etiqueta !== '')</optgroup>@endif
@endforeach
