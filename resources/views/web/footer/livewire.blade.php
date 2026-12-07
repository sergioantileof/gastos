{{--
    Scripts de Livewire (incluye Alpine) + arranque seguro + diagnóstico.

    Livewire arranca en el evento DOMContentLoaded. Si el hosting retrasa la
    ejecución de los scripts (Cloudflare Rocket Loader, optimización de JS de
    LiteSpeed/cPanel, etc.), ese evento ya pasó y Livewire nunca se inicia:
    los campos con wire:model quedan vacíos y los filtros no responden.
--}}
@livewireScripts

<script data-cfasync="false">
(function () {
    document.addEventListener('livewire:init', function () {
        window.__livewireIniciado = true;

        // Si una actualización falla, se avisa en pantalla con el código HTTP.
        window.Livewire.hook('request', function (r) {
            r.fail(function (e) {
                avisar('El servidor respondió ' + e.status + ' al actualizar la pantalla.'
                    + (e.status == 419 ? ' La sesión expiró: recarga la página.' : '')
                    + (e.status == 403 ? ' Algún filtro del servidor (ModSecurity, firewall) bloqueó la petición.' : ''));
            });
        });
    });

    // 1. Arranque de respaldo: si DOMContentLoaded ya ocurrió, Livewire no se
    //    inició solo, así que se inicia aquí (una sola vez).
    function arrancarSiHaceFalta() {
        if (window.__livewireIniciado || !window.Livewire || !window.Livewire.start) return;
        window.Livewire.start();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setTimeout(arrancarSiHaceFalta, 0); });
    } else {
        setTimeout(arrancarSiHaceFalta, 0);
    }

    // 2. Diagnóstico: si hay componentes Livewire en la página y no arrancó, se avisa.
    window.addEventListener('load', function () {
        setTimeout(function () {
            if (window.__livewireIniciado || !document.querySelector('[wire\\:id]')) return;
            var script = document.querySelector('script[data-update-uri]');
            if (!script) {
                avisar('Livewire no insertó su script en la página.');
            } else if (!window.Livewire) {
                avisar('No se pudo cargar el archivo de Livewire: ' + script.src
                    + '. Publica los archivos de Livewire en public/vendor/livewire: php artisan vendor:publish --tag=livewire:assets --force');
            } else {
                avisar('Livewire se cargó pero no se pudo iniciar. Revisa la consola del navegador (F12).');
            }
        }, 1500);
    });

    function avisar(texto) {
        console.error('[App Gastos] ' + texto);
        var id = 'aviso-livewire';
        var caja = document.getElementById(id);
        if (!caja) {
            caja = document.createElement('div');
            caja.id = id;
            caja.setAttribute('role', 'alert');
            caja.style.cssText = 'position:fixed;left:16px;right:16px;bottom:16px;z-index:99999;max-width:720px;margin:0 auto;'
                + 'background:#7f1d1d;color:#fff;padding:12px 44px 12px 16px;border-radius:12px;font:14px/1.45 system-ui,sans-serif;'
                + 'box-shadow:0 10px 30px rgba(0,0,0,.25)';
            var cerrar = document.createElement('button');
            cerrar.type = 'button';
            cerrar.textContent = '×';
            cerrar.setAttribute('aria-label', 'Cerrar');
            cerrar.style.cssText = 'position:absolute;right:10px;top:6px;background:none;border:0;color:#fff;font-size:22px;cursor:pointer';
            cerrar.onclick = function () { caja.remove(); };
            caja.appendChild(document.createElement('span'));
            caja.appendChild(cerrar);
            document.body.appendChild(caja);
        }
        caja.firstChild.textContent = 'Interactividad no disponible. ' + texto;
    }
})();
</script>
