{{--
    Navegación superior. Los menús usan <details>/<summary>: funcionan sin
    JavaScript; el script del final solo cierra los menús al hacer clic fuera,
    al abrir otro o con Escape.
--}}
@php
    $activo = fn (...$patrones) => request()->is(...$patrones);

    $secciones = [
        'movimientos' => ['Movimientos', 'fa-list-ul', 'movimientos', $activo('movimientos', 'movimientos/create', 'movimientos/edit/*', 'movimientos/show/*',
                          'movimientos/copiar/*', 'movimientos/exportar', 'movimientodetalles/show/*', 'movimientodetalles/agregar/*', 'movimientodetalles/modificar*')],
        'periodos' => ['Períodos', 'fa-bar-chart', 'movimientos/periodos', $activo('movimientos/periodos', 'movimientos/proyeccion/*', 'movimientodetalles/mes*',
                       'movimientodetalles/detalle/*', 'movimientodetalles/edit/*')],
        'ingresos' => ['Ingresos', 'fa-arrow-circle-down', 'ingresos', $activo('ingresos', 'ingresos/*')],
        'saldos' => ['Saldos', 'fa-university', 'saldos', $activo('saldos', 'saldos/*')],
    ];

    $menus = [
        'compras' => ['Compras', 'fa-shopping-cart', $activo('compras*', 'comprasDetalles*', 'productos*', 'categorias', 'categorias/*'), [
            ['Compras', 'fa-shopping-cart', 'compras'],
            ['Productos', 'fa-cube', 'productos'],
            ['Categorías de productos', 'fa-folder-o', 'categorias'],
        ]],
        'compartir' => ['Compartir', 'fa-users', $activo('movimientos/compartidos', 'usuarioacceso*'), [
            ['Compartidos conmigo', 'fa-share-alt', 'movimientos/compartidos'],
            ['Mis invitados', 'fa-user-plus', 'usuarioacceso'],
        ]],
    ];

    $configuracion = [
        ['Configuraciones', 'fa-sliders', 'configuraciones'],
        ['Tipos de gasto', 'fa-tags', 'tipogastos'],
        ['Categorías de gasto', 'fa-folder-o', 'categoriagastos'],
        ['Medios de pago', 'fa-credit-card', 'mediopagos'],
        ['Proveedores', 'fa-building-o', 'proveedores'],
        ['Tipos de ingreso', 'fa-money', 'tipoingresos'],
        ['Estados', 'fa-flag-o', 'estados'],
    ];
    $configActiva = $activo('configuraciones*', 'tipogastos*', 'categoriagastos*', 'mediopagos*', 'proveedores*', 'tipoingresos*', 'estados*');

    $usuario = auth()->user();
    $iniciales = $usuario ? mb_strtoupper(mb_substr($usuario->name ?? '', 0, 1) . mb_substr($usuario->apellido ?? '', 0, 1)) : '';
@endphp

<header class="gn" id="navegacion">
    <style>
        .gn { position:sticky; top:0; z-index:1000; background:rgba(255,255,255,.92); backdrop-filter:saturate(180%) blur(10px);
              -webkit-backdrop-filter:saturate(180%) blur(10px); border-bottom:1px solid #e5e7eb; font-size:14.5px; color:#111827; }
        .gn *, .gn *::before, .gn *::after { box-sizing:border-box; }
        .gn a { text-decoration:none; }
        .gn ul { list-style:none; margin:0; padding:0; }
        .gn-barra { max-width:1240px; margin:0 auto; padding:0 20px; height:64px; display:flex; align-items:center; gap:20px; }
        .gn-marca { display:flex; align-items:center; gap:10px; font-weight:800; font-size:17px; color:#111827; white-space:nowrap; }
        .gn-marca:hover { color:#111827; }
        .gn-logo { width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg,#6366f1,#4338ca); color:#fff;
                   display:inline-flex; align-items:center; justify-content:center; font-size:16px; box-shadow:0 4px 12px rgba(79,70,229,.35); }

        .gn-links { display:flex; align-items:center; gap:2px; flex:1; }
        .gn-link, .gn-menu > summary { display:inline-flex; align-items:center; gap:7px; height:38px; padding:0 12px; border-radius:10px;
                    color:#475569; font-weight:600; cursor:pointer; white-space:nowrap; transition:background .15s, color .15s; list-style:none; }
        .gn-menu > summary::-webkit-details-marker { display:none; }
        .gn-link .fa, .gn-menu > summary .fa:first-child { color:#94a3b8; transition:color .15s; }
        .gn-link:hover, .gn-menu > summary:hover, .gn-menu[open] > summary { background:#f1f5f9; color:#111827; }
        .gn-link.activo, .gn-menu.activo > summary { background:#eef2ff; color:#4338ca; }
        .gn-link.activo .fa, .gn-menu.activo > summary .fa:first-child { color:#4f46e5; }
        .gn-menu > summary .fa-angle-down { font-size:13px; color:#94a3b8; transition:transform .2s; }
        .gn-menu[open] > summary .fa-angle-down { transform:rotate(180deg); }
        .gn-menu > summary:focus-visible, .gn-link:focus-visible, .gn-boton:focus-visible { outline:2px solid #6366f1; outline-offset:2px; }

        .gn-menu { position:relative; }
        .gn-desplegable { position:absolute; top:calc(100% + 8px); left:0; min-width:230px; background:#fff; border:1px solid #e5e7eb;
                          border-radius:14px; box-shadow:0 16px 40px rgba(16,24,40,.14); padding:6px; animation:gn-entrar .14s ease-out; }
        .gn-desplegable.derecha { left:auto; right:0; }
        @keyframes gn-entrar { from { opacity:0; transform:translateY(-4px); } to { opacity:1; transform:none; } }
        .gn-desplegable a, .gn-desplegable button { display:flex; align-items:center; gap:10px; width:100%; padding:9px 12px; border-radius:9px;
                          color:#374151; font-weight:500; font-size:14px; background:none; border:0; text-align:left; cursor:pointer; }
        .gn-desplegable a .fa, .gn-desplegable button .fa { width:16px; text-align:center; color:#94a3b8; }
        .gn-desplegable a:hover, .gn-desplegable button:hover { background:#eef2ff; color:#4338ca; }
        .gn-desplegable a:hover .fa, .gn-desplegable button:hover .fa { color:#4f46e5; }
        .gn-desplegable a.activo { color:#4338ca; font-weight:600; }
        .gn-desplegable hr { border:0; border-top:1px solid #f1f5f9; margin:6px 4px; }
        .gn-desplegable form { margin:0; }
        .gn-usuario-datos { padding:10px 12px 8px; }
        .gn-usuario-datos strong { display:block; font-size:14px; color:#111827; }
        .gn-usuario-datos small { color:#6b7280; font-size:12.5px; word-break:break-all; }

        .gn-derecha { display:flex; align-items:center; gap:8px; margin-left:auto; }
        .gn-boton { display:inline-flex; align-items:center; gap:7px; height:38px; padding:0 14px; border-radius:10px; font-weight:600;
                    background:#4f46e5; color:#fff; box-shadow:0 4px 12px rgba(79,70,229,.3); white-space:nowrap; transition:background .15s; }
        .gn-boton:hover { background:#4338ca; color:#fff; }
        .gn-icono > summary { width:38px; padding:0; justify-content:center; }
        .gn-avatar > summary { padding:0 6px 0 4px; gap:6px; }
        .gn-iniciales { width:32px; height:32px; border-radius:50%; background:#0f172a; color:#fff; font-size:12.5px; font-weight:700;
                        display:inline-flex; align-items:center; justify-content:center; letter-spacing:.02em; }

        /* Móvil */
        .gn-movil { display:none; margin-left:auto; }
        .gn-movil > summary { list-style:none; width:42px; height:42px; border-radius:10px; display:flex; align-items:center; justify-content:center;
                              font-size:20px; color:#334155; cursor:pointer; }
        .gn-movil > summary::-webkit-details-marker { display:none; }
        .gn-movil > summary:hover { background:#f1f5f9; }
        .gn-movil[open] > summary .fa-bars::before { content:"\f00d"; }
        .gn-panel { position:fixed; left:0; right:0; top:64px; bottom:0; background:#fff; overflow-y:auto; padding:12px 16px 32px;
                    border-top:1px solid #e5e7eb; animation:gn-entrar .15s ease-out; }
        .gn-panel h6 { margin:18px 8px 6px; font-size:11.5px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#94a3b8; }
        .gn-panel a, .gn-panel button { display:flex; align-items:center; gap:12px; width:100%; padding:12px 10px; border-radius:10px; color:#1f2937;
                     font-weight:600; font-size:15.5px; background:none; border:0; text-align:left; cursor:pointer; }
        .gn-panel a .fa, .gn-panel button .fa { width:18px; text-align:center; color:#94a3b8; }
        .gn-panel a.activo { background:#eef2ff; color:#4338ca; }
        .gn-panel a.activo .fa { color:#4f46e5; }
        .gn-panel .gn-boton { justify-content:center; color:#fff; margin-top:8px; height:46px; }
        .gn-panel .gn-boton .fa { color:#fff; }
        .gn-panel form { margin:0; }

        @media (max-width: 1100px) { .gn-link .gn-texto-largo { display:none; } }
        @media (max-width: 991px) {
            .gn-links, .gn-derecha { display:none; }
            .gn-movil { display:block; }
        }
        @media print { .gn { display:none; } }
    </style>

    <div class="gn-barra">
        <a href="{{ auth()->check() ? url('movimientos') : url('/') }}" class="gn-marca">
            <span class="gn-logo"><i class="fa fa-pie-chart"></i></span>
            App Gastos
        </a>

        @guest
            <nav class="gn-links" aria-label="Principal"></nav>
            <div class="gn-derecha">
                <a href="{{ url('/') }}" class="gn-link {{ request()->routeIs('inicio') ? 'activo' : '' }}"><i class="fa fa-sign-in"></i> Acceder</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="gn-boton"><i class="fa fa-user-plus"></i> Regístrate</a>
                @endif
            </div>
            <details class="gn-movil">
                <summary aria-label="Abrir menú"><i class="fa fa-bars"></i></summary>
                <div class="gn-panel">
                    <a href="{{ url('/') }}"><i class="fa fa-sign-in"></i> Acceder</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="gn-boton"><i class="fa fa-user-plus"></i> Regístrate</a>
                    @endif
                </div>
            </details>
        @else
            {{-- Escritorio --}}
            <nav class="gn-links" aria-label="Principal">
                @foreach($secciones as [$texto, $icono, $ruta, $esActivo])
                    <a href="{{ url($ruta) }}" class="gn-link {{ $esActivo ? 'activo' : '' }}" @if($esActivo) aria-current="page" @endif>
                        <i class="fa {{ $icono }}"></i> {{ $texto }}
                    </a>
                @endforeach

                @foreach($menus as [$texto, $icono, $esActivo, $opciones])
                    <details class="gn-menu {{ $esActivo ? 'activo' : '' }}">
                        <summary><i class="fa {{ $icono }}"></i> {{ $texto }} <i class="fa fa-angle-down"></i></summary>
                        <div class="gn-desplegable">
                            @foreach($opciones as [$t, $i, $r])
                                <a href="{{ url($r) }}" class="{{ request()->is($r, $r . '/*') ? 'activo' : '' }}"><i class="fa {{ $i }}"></i> {{ $t }}</a>
                            @endforeach
                        </div>
                    </details>
                @endforeach
            </nav>

            <div class="gn-derecha">
                <a href="{{ url('movimientos/create') }}" class="gn-boton"><i class="fa fa-plus"></i> Nuevo gasto</a>

                <details class="gn-menu gn-icono {{ $configActiva ? 'activo' : '' }}">
                    <summary title="Configuración" aria-label="Configuración"><i class="fa fa-cog"></i></summary>
                    <div class="gn-desplegable derecha">
                        @foreach($configuracion as [$t, $i, $r])
                            <a href="{{ url($r) }}" class="{{ request()->is($r, $r . '/*') ? 'activo' : '' }}"><i class="fa {{ $i }}"></i> {{ $t }}</a>
                        @endforeach
                    </div>
                </details>

                <details class="gn-menu gn-avatar">
                    <summary title="{{ $usuario->name }}" aria-label="Menú de usuario">
                        <span class="gn-iniciales">{{ $iniciales ?: '?' }}</span>
                        <i class="fa fa-angle-down"></i>
                    </summary>
                    <div class="gn-desplegable derecha">
                        <div class="gn-usuario-datos">
                            <strong>{{ trim($usuario->name . ' ' . ($usuario->apellido ?? '')) }}</strong>
                            <small>{{ $usuario->email }}</small>
                        </div>
                        <hr>
                        @if(Route::has('profile.show'))
                            <a href="{{ route('profile.show') }}"><i class="fa fa-user-circle-o"></i> Mi perfil</a>
                        @endif
                        <a href="{{ url('usuarioacceso') }}"><i class="fa fa-user-plus"></i> Mis invitados</a>
                        <hr>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"><i class="fa fa-sign-out"></i> Cerrar sesión</button>
                        </form>
                    </div>
                </details>
            </div>

            {{-- Móvil --}}
            <details class="gn-movil">
                <summary aria-label="Abrir menú"><i class="fa fa-bars"></i></summary>
                <div class="gn-panel">
                    <a href="{{ url('movimientos/create') }}" class="gn-boton"><i class="fa fa-plus"></i> Nuevo gasto</a>

                    <h6>Gastos</h6>
                    @foreach($secciones as [$texto, $icono, $ruta, $esActivo])
                        <a href="{{ url($ruta) }}" class="{{ $esActivo ? 'activo' : '' }}"><i class="fa {{ $icono }}"></i> {{ $texto }}</a>
                    @endforeach

                    @foreach($menus as [$texto, , , $opciones])
                        <h6>{{ $texto }}</h6>
                        @foreach($opciones as [$t, $i, $r])
                            <a href="{{ url($r) }}" class="{{ request()->is($r, $r . '/*') ? 'activo' : '' }}"><i class="fa {{ $i }}"></i> {{ $t }}</a>
                        @endforeach
                    @endforeach

                    <h6>Configuración</h6>
                    @foreach($configuracion as [$t, $i, $r])
                        <a href="{{ url($r) }}" class="{{ request()->is($r, $r . '/*') ? 'activo' : '' }}"><i class="fa {{ $i }}"></i> {{ $t }}</a>
                    @endforeach

                    <h6>{{ trim($usuario->name . ' ' . ($usuario->apellido ?? '')) }}</h6>
                    @if(Route::has('profile.show'))
                        <a href="{{ route('profile.show') }}"><i class="fa fa-user-circle-o"></i> Mi perfil</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"><i class="fa fa-sign-out"></i> Cerrar sesión</button>
                    </form>
                </div>
            </details>
        @endguest
    </div>

    <script data-cfasync="false">
    (function () {
        var nav = document.getElementById('navegacion');
        if (!nav) return;
        var menus = nav.querySelectorAll('details');
        // Al abrir un menú se cierran los demás.
        menus.forEach(function (d) {
            d.addEventListener('toggle', function () {
                if (!d.open) { if (d.classList.contains('gn-movil')) document.body.style.overflow = ''; return; }
                menus.forEach(function (o) { if (o !== d) o.open = false; });
                document.body.style.overflow = d.classList.contains('gn-movil') ? 'hidden' : '';
            });
        });
        function cerrarTodo() { menus.forEach(function (d) { d.open = false; }); document.body.style.overflow = ''; }
        // Clic fuera o Escape: cierra.
        document.addEventListener('click', function (e) { if (!nav.contains(e.target)) cerrarTodo(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') cerrarTodo(); });
        // Al elegir una opción del panel móvil, se cierra.
        nav.querySelectorAll('.gn-panel a').forEach(function (a) { a.addEventListener('click', cerrarTodo); });
    })();
    </script>
</header>
