/* App Gastos — comportamiento común de las vistas modernizadas (sin dependencias).
 *
 * <div data-ui-tabla>                       contenedor
 *   <input data-ui-buscar>                  filtra filas por texto (sin tildes, sin mayúsculas)
 *   <span data-ui-conteo></span>            "N de M"
 *   <table> <th data-ordenar="texto|numero">  ordena al hacer clic (usa data-valor de la celda si existe)
 *           <tbody> <tr> ...                  <tr data-ui-fija> no se filtra ni ordena
 *   <div data-ui-sin-resultados hidden>     se muestra si la búsqueda no encuentra nada
 *
 * <form data-ui-confirmar="¿Seguro?">        pide confirmación antes de enviar
 * <div data-ui-aviso>                        se oculta solo a los 6 s (botón [data-ui-cerrar] lo cierra)
 */
(function () {
    'use strict';

    function normalizar(texto) {
        return String(texto || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
    }

    function valorCelda(fila, indice, tipo) {
        var celda = fila.cells[indice];
        if (!celda) return tipo === 'numero' ? 0 : '';
        var crudo = celda.hasAttribute('data-valor') ? celda.getAttribute('data-valor') : celda.textContent;
        if (tipo === 'numero') {
            var n = parseFloat(String(crudo).replace(/[^0-9,.\-]/g, '').replace(/\./g, '').replace(',', '.'));
            if (celda.hasAttribute('data-valor')) n = parseFloat(crudo);
            return isNaN(n) ? 0 : n;
        }
        return normalizar(crudo);
    }

    function iniciarTabla(raiz) {
        var tabla = raiz.querySelector('table');
        if (!tabla || !tabla.tBodies[0]) return;
        var cuerpo = tabla.tBodies[0];
        var buscar = raiz.querySelector('[data-ui-buscar]');
        var conteo = raiz.querySelector('[data-ui-conteo]');
        var vacio = raiz.querySelector('[data-ui-sin-resultados]');
        var filas = function () { return Array.prototype.filter.call(cuerpo.rows, function (f) { return !f.hasAttribute('data-ui-fija'); }); };

        function filtrar() {
            var q = normalizar(buscar ? buscar.value : '');
            var todas = filas(), visibles = 0;
            todas.forEach(function (f) {
                var ok = !q || normalizar(f.textContent).indexOf(q) !== -1;
                f.classList.toggle('ui-oculta', !ok);
                if (ok) visibles++;
            });
            if (conteo) conteo.innerHTML = q ? '<strong>' + visibles + '</strong> de ' + todas.length : '<strong>' + todas.length + '</strong>';
            if (vacio) vacio.hidden = visibles !== 0 || todas.length === 0;
        }

        if (buscar) {
            buscar.addEventListener('input', filtrar);
            buscar.addEventListener('keydown', function (e) { if (e.key === 'Escape') { buscar.value = ''; filtrar(); } });
        }

        Array.prototype.forEach.call(tabla.querySelectorAll('th[data-ordenar]'), function (th) {
            th.setAttribute('tabindex', '0');
            th.setAttribute('role', 'button');
            function ordenar() {
                var indice = Array.prototype.indexOf.call(th.parentNode.children, th);
                var tipo = th.getAttribute('data-ordenar') || 'texto';
                var asc = !th.classList.contains('asc');
                Array.prototype.forEach.call(tabla.querySelectorAll('th[data-ordenar]'), function (o) { o.classList.remove('asc', 'desc'); });
                th.classList.add(asc ? 'asc' : 'desc');
                var fijas = Array.prototype.filter.call(cuerpo.rows, function (f) { return f.hasAttribute('data-ui-fija'); });
                filas().sort(function (a, b) {
                    var x = valorCelda(a, indice, tipo), y = valorCelda(b, indice, tipo);
                    var r = tipo === 'numero' ? x - y : x.localeCompare(y, 'es');
                    return asc ? r : -r;
                }).concat(fijas).forEach(function (f) { cuerpo.appendChild(f); });
            }
            th.addEventListener('click', ordenar);
            th.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); ordenar(); } });
        });

        filtrar();
    }


    /*
     * Select de categoría dependiente del tipo de gasto:
     * <select data-ui-categorias='[{"id":1,"texto":"Luz","tipo":2},…]' data-ui-tipo="tipo_gasto_id">
     *  - Al cambiar el tipo, muestra sus categorías (+ las "Sin tipo asignado").
     *  - Si la categoría elegida no es del nuevo tipo, se limpia.
     *  - Al elegir una categoría con tipo, completa el select de tipo.
     */
    function iniciarCategorias(sel) {
        var tipoSel = document.getElementById(sel.getAttribute('data-ui-tipo'));
        var categorias;
        try { categorias = JSON.parse(sel.getAttribute('data-ui-categorias') || '[]'); } catch (e) { return; }
        if (!tipoSel) return;
        var vacio = sel.getAttribute('data-ui-vacio') || 'Elegir…';

        function nombreTipo(id) {
            for (var i = 0; i < tipoSel.options.length; i++) {
                if (tipoSel.options[i].value === String(id)) return tipoSel.options[i].text;
            }
            return null;
        }
        function opcion(c, elegida) {
            var o = document.createElement('option');
            o.value = String(c.id); o.text = c.texto; o.selected = String(c.id) === elegida;
            return o;
        }
        function grupo(etiqueta, lista, elegida) {
            var g = document.createElement('optgroup'); g.label = etiqueta;
            lista.forEach(function (c) { g.appendChild(opcion(c, elegida)); });
            return g;
        }
        function armar() {
            var tipo = tipoSel.value, elegida = sel.value;
            var sinTipo = categorias.filter(function (c) { return c.tipo === null; });
            var compatible = !elegida || categorias.some(function (c) {
                return String(c.id) === elegida && (c.tipo === null || !tipo || String(c.tipo) === tipo);
            });
            if (!compatible) elegida = '';

            sel.innerHTML = '';
            var primera = document.createElement('option');
            primera.value = ''; primera.text = tipo ? vacio : vacio + ' (o elige primero el tipo)';
            sel.appendChild(primera);

            if (tipo) {
                categorias.filter(function (c) { return String(c.tipo) === tipo; })
                    .forEach(function (c) { sel.appendChild(opcion(c, elegida)); });
            } else {
                var orden = [];
                categorias.forEach(function (c) { if (c.tipo !== null && orden.indexOf(c.tipo) < 0) orden.push(c.tipo); });
                orden.sort(function (a, b) { return String(nombreTipo(a)).localeCompare(String(nombreTipo(b)), 'es'); });
                orden.forEach(function (t) {
                    sel.appendChild(grupo(nombreTipo(t) || 'Tipo ' + t, categorias.filter(function (c) { return c.tipo === t; }), elegida));
                });
            }
            if (sinTipo.length) sel.appendChild(grupo('Sin tipo asignado', sinTipo, elegida));
            sel.value = elegida;
        }

        tipoSel.addEventListener('change', armar);
        sel.addEventListener('change', function () {
            var elegida = sel.value;
            var cat = categorias.filter(function (c) { return String(c.id) === elegida; })[0];
            if (cat && cat.tipo !== null && String(cat.tipo) !== tipoSel.value) {
                tipoSel.value = String(cat.tipo);
                armar();
            }
        });
    }

    function iniciar() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-ui-tabla]'), iniciarTabla);
        Array.prototype.forEach.call(document.querySelectorAll('select[data-ui-categorias]'), iniciarCategorias);

        // La tecla "/" lleva al primer buscador de la página.
        document.addEventListener('keydown', function (e) {
            if (e.key !== '/' || /INPUT|SELECT|TEXTAREA/.test(e.target.tagName) || e.target.isContentEditable) return;
            var b = document.querySelector('[data-ui-buscar]');
            if (b) { e.preventDefault(); b.focus(); }
        });

        Array.prototype.forEach.call(document.querySelectorAll('form[data-ui-confirmar]'), function (f) {
            f.addEventListener('submit', function (e) {
                if (!window.confirm(f.getAttribute('data-ui-confirmar'))) e.preventDefault();
            });
        });

        // Evita doble envío: deshabilita el botón al enviar.
        Array.prototype.forEach.call(document.querySelectorAll('form[data-ui-form]'), function (f) {
            f.addEventListener('submit', function () {
                var b = f.querySelector('[type=submit]');
                if (b) { setTimeout(function () { b.disabled = true; b.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Guardando…'; }, 0); }
            });
        });

        Array.prototype.forEach.call(document.querySelectorAll('[data-ui-aviso]'), function (a) {
            var cerrar = function () { a.style.transition = 'opacity .3s'; a.style.opacity = '0'; setTimeout(function () { a.remove(); }, 300); };
            var boton = a.querySelector('[data-ui-cerrar]');
            if (boton) boton.addEventListener('click', cerrar);
            setTimeout(cerrar, 6000);
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
    else iniciar();
})();
