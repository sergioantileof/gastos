@section('titulo', 'Movimientos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">

    @if(Session::has('mensaje'))
        {{-- Aviso de la última acción (se oculta solo a los 6 segundos) --}}
        <div x-data="{ visible: true }" x-init="setTimeout(() => visible = false, 6000)" x-show="visible" x-transition.opacity
             role="status"
             style="margin-top:24px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;
                    border-radius:12px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:14.5px">
            <span><i class="fa fa-check-circle"></i>&nbsp; {{ Session::get('mensaje') }}</span>
            <button type="button" @click="visible = false" aria-label="Cerrar"
                    style="background:none;border:0;color:#065f46;font-size:18px;line-height:1;cursor:pointer">&times;</button>
        </div>
    @endif

    @livewire('admin.movimiento.listado')
</div>

<script data-cfasync="false">
// Respaldo: si Livewire no arrancó, los filtros envían el formulario (recarga la página).
(function () {
    var espera;
    function alCambiar(e) {
        if (window.__livewireIniciado) return;
        var form = e.target.form;
        if (!form || form.id !== 'mcl-form-filtros') return;
        clearTimeout(espera);
        espera = setTimeout(function () { form.submit(); }, e.target.type === 'search' && e.type === 'input' ? 600 : 0);
    }
    document.addEventListener('input', alCambiar);
    document.addEventListener('change', alCambiar);
})();
</script>
@endsection
