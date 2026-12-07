@props(['icono' => 'fa-inbox', 'titulo'])
<div class="ui-vacio">
    <i class="fa {{ $icono }}"></i>
    <h2>{{ $titulo }}</h2>
    <p>{{ $slot }}</p>
</div>
