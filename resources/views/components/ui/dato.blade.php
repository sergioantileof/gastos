@props(['etiqueta'])
<div {{ $attributes->merge(['class' => 'ui-dato']) }}>
    <dt>{{ $etiqueta }}</dt>
    <dd>{{ $slot }}</dd>
</div>
