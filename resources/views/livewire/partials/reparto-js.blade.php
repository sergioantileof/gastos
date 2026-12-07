<script data-cfasync="false">
// Reglas del reparto entre participantes, compartidas por "Copiar movimiento"
// y "Editar cuota". El total nunca supera el 100%: si al subir el porcentaje
// de alguien se pasa de 100, el exceso se descuenta del participante anterior
// (y si no alcanza, de los anteriores a él; luego de los siguientes).
window.repartoMixin = {
    _r2(n) { return Math.round(n * 100) / 100; },
    _num(v) { const n = Number(String(v ?? '').replace(',', '.')); return isNaN(n) ? 0 : n; },
    _clave(u) { return 'user' + u + '_porcentaje'; },
    _poner(u, v) { this.$wire[this._clave(u)] = v === '' ? '' : String(this._r2(v)); },

    /** Suma de los 5 participantes (visibles o no). */
    sumaTotal() {
        return this._r2([1, 2, 3, 4, 5].reduce((s, u) => s + this._num(this.$wire[this._clave(u)]), 0));
    },

    /** Se llama al mover la barra o escribir el porcentaje del participante u. */
    ajustar(u, valor) {
        if (valor === '' || valor === null || valor === undefined) { this._poner(u, ''); return; }

        const escrito = this._num(valor);
        const v = Math.min(100, Math.max(0, escrito));
        // Si el valor es válido se deja tal cual (permite escribir "12." o "12,5").
        this.$wire[this._clave(u)] = v === escrito ? String(valor) : String(v);

        let exceso = this._r2(this.sumaTotal() - 100);
        if (exceso <= 0) return;

        const anteriores = [1, 2, 3, 4, 5].filter(o => o < u).reverse();
        const siguientes = [1, 2, 3, 4, 5].filter(o => o > u);
        for (const o of [...anteriores, ...siguientes]) {
            if (exceso <= 0) break;
            const actual = this._num(this.$wire[this._clave(o)]);
            if (actual <= 0) continue;
            const descuento = Math.min(actual, exceso);
            this._poner(o, actual - descuento);
            exceso = this._r2(exceso - descuento);
        }
    },

    /** Para datos antiguos que suman más de 100%: descuenta desde el último participante. */
    ajustarA100() {
        let exceso = this._r2(this.sumaTotal() - 100);
        for (const o of [5, 4, 3, 2, 1]) {
            if (exceso <= 0) break;
            const actual = this._num(this.$wire[this._clave(o)]);
            if (actual <= 0) continue;
            const descuento = Math.min(actual, exceso);
            this._poner(o, actual - descuento);
            exceso = this._r2(exceso - descuento);
        }
    },
};
</script>
