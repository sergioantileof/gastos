@section('titulo', 'Copiar Movimiento')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@include('livewire.partials.reparto-js')
<script>
// Datos Alpine del formulario de copia. Es una función global definida antes
// del componente, así x-data la encuentra sin depender del orden de carga.
window.copiarMovimiento = function (visiblesIniciales, original) {
    return {
        ...window.repartoMixin,
        visibles: visiblesIniciales,
        original: original,
        terminoAuto: true,
        colores: ['#4f46e5', '#0891b2', '#db2777', '#ea580c', '#16a34a'],
        CUOTAS_INDEFINIDO: {{ \App\Actions\CrearMovimiento::CUOTAS_INDEFINIDO }},

        init() {
            // Si el término guardado coincide con el calculado, se mantiene automático.
            this.terminoAuto = !this.$wire.periodo_termino || this.$wire.periodo_termino === this.terminoCalculado();
            const recalcular = () => { if (this.terminoAuto) this.$wire.periodo_termino = this.terminoCalculado(); };
            this.$watch('terminoAuto', recalcular);
            this.$watch('$wire.plazo', recalcular);
            this.$watch('$wire.periodo_inicio', recalcular);
            recalcular();
        },

        // ----- cálculos (misma lógica que el servidor) -----
        esIndefinido() { return this.$wire.plazo !== '' && Number(this.$wire.plazo) === 0; },
        cuotas() {
            const p = parseInt(this.$wire.plazo, 10);
            if (isNaN(p) || p < 0) return 0;
            return p === 0 ? this.CUOTAS_INDEFINIDO : Math.min(p, 120);
        },
        cuota() {
            const total = Number(this.$wire.total) || 0;
            const p = parseInt(this.$wire.plazo, 10);
            if (isNaN(p) || p < 0) return 0;
            return p === 0 ? total : Math.ceil(total / p);
        },
        pct(u) { return Number(this.$wire['user' + u + '_porcentaje']) || 0; },
        montoUsuario(u) {   // Helpers::distruyeGasto
            const p = this.pct(u);
            if (!p) return 0;
            return p > 100 ? this.cuota() : Math.ceil(this.cuota() * p / 100);
        },
        sumaPorcentajes() {
            return Math.round(this.visibles.reduce((s, u) => s + this.pct(u), 0) * 100) / 100;
        },

        // ----- períodos -----
        sumarMeses(ym, n) {
            if (!/^\d{4}-\d{2}$/.test(ym || '')) return null;
            const [a, m] = ym.split('-').map(Number);
            const d = new Date(a, m - 1 + n, 1);
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
        },
        terminoCalculado() {
            const c = this.cuotas();
            return c ? (this.sumarMeses(this.$wire.periodo_inicio, c - 1) || '') : '';
        },
        etiquetaMes(ym) {
            const [a, m] = ym.split('-').map(Number);
            return new Date(a, m - 1, 1).toLocaleDateString('es-CL', { month: 'short', year: 'numeric' }).replace('.', '');
        },
        meses() {
            const c = this.cuotas();
            if (!c || !this.sumarMeses(this.$wire.periodo_inicio, 0)) return [];
            return Array.from({ length: c }, (_, i) => this.etiquetaMes(this.sumarMeses(this.$wire.periodo_inicio, i)));
        },
        rangoPeriodos() {
            const ini = this.sumarMeses(this.$wire.periodo_inicio, 0);
            if (!ini) return '—';
            const fin = this.$wire.periodo_termino;
            return this.etiquetaMes(ini) + ' → ' + (fin && this.sumarMeses(fin, 0) ? this.etiquetaMes(fin) : 'indefinido');
        },
        textoCuotas() {
            const c = this.cuotas();
            if (!c) return 'Indica el plazo';
            if (this.esIndefinido()) return 'Plazo indefinido · ' + c + ' cuotas generadas';
            return c === 1 ? 'Pago único' : c + ' cuotas';
        },

        // ----- acciones -----
        repartir(usuarios) {
            const base = Math.floor(10000 / usuarios.length) / 100;
            [1, 2, 3, 4, 5].forEach(u => { this.$wire['user' + u + '_porcentaje'] = ''; });
            usuarios.forEach(u => { this.$wire['user' + u + '_porcentaje'] = String(base); });
            // El resto (por redondeo) queda para el usuario principal.
            const resto = Math.round((100 - base * usuarios.length) * 100) / 100;
            this.$wire.user1_porcentaje = String(Math.round((this.pct(1) + resto) * 100) / 100);
        },
        agregarParticipante() {
            const siguiente = [2, 3, 4, 5].find(u => !this.visibles.includes(u));
            if (siguiente) this.visibles.push(siguiente);
        },

        // ----- formato -----
        clp(n) {
            return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 }).format(n || 0);
        },
        fechaISO(d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); },
        hoy() { return this.fechaISO(new Date()); },
        ayer() { const d = new Date(); d.setDate(d.getDate() - 1); return this.fechaISO(d); },
        mesDesdeHoy(n) { const d = new Date(); return this.sumarMeses(d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0'), n); },
    };
};
</script>

<div class="container">
    @livewire('admin.movimiento.copiar', ['movimiento' => $id])
</div>

@endsection
