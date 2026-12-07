@section('titulo', 'Editar cuota')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@include('livewire.partials.reparto-js')
<script data-cfasync="false">
// Datos Alpine del formulario de cuota (definidos antes del componente).
window.editarCuota = function (visiblesIniciales, original) {
    return {
        ...window.repartoMixin,
        visibles: visiblesIniciales,
        original: original,
        colores: ['#4f46e5', '#0891b2', '#db2777', '#ea580c', '#16a34a'],

        pct(u) { return Number(this.$wire['user' + u + '_porcentaje']) || 0; },
        // Misma regla que Helpers::distruyeGasto
        montoUsuario(u) {
            const p = this.pct(u), total = Number(this.$wire.total) || 0;
            if (!p) return 0;
            return p > 100 ? total : Math.ceil(total * p / 100);
        },
        suma() { return Math.round(this.visibles.reduce((s, u) => s + this.pct(u), 0) * 100) / 100; },
        repartir(usuarios) {
            const base = Math.floor(10000 / usuarios.length) / 100;
            [1, 2, 3, 4, 5].forEach(u => { this.$wire['user' + u + '_porcentaje'] = ''; });
            usuarios.forEach(u => { this.$wire['user' + u + '_porcentaje'] = String(base); });
            const resto = Math.round((100 - base * usuarios.length) * 100) / 100;
            this.$wire.user1_porcentaje = String(Math.round((this.pct(1) + resto) * 100) / 100);
        },
        agregarParticipante() {
            const siguiente = [2, 3, 4, 5].find(u => !this.visibles.includes(u));
            if (siguiente) this.visibles.push(siguiente);
        },
        clp(n) { return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 }).format(n || 0); },
    };
};
</script>

<div class="container">
    @livewire('admin.movimiento-detalle.editar-cuota', ['movimiento' => (int) $id, 'cuota' => (int) $idDet, 'estado' => (int) $estado])
</div>
@endsection
