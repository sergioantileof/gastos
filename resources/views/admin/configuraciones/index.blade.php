@section('titulo', 'Configuración')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $uid = auth()->id();
    $contar = fn ($modelo) => $modelo::where('user_id', $uid)->count();
    $grupos = [
        'Gastos' => [
            ['Tipos de gasto', 'fa-tags', 'tipogastos', 'Fijo, variable, ocasional…', $contar(\App\Models\TipoGasto::class)],
            ['Categorías de gasto', 'fa-folder-o', 'categoriagastos', 'Hogar, transporte, salud…', $contar(\App\Models\CategoriaGasto::class)],
            ['Medios de pago', 'fa-credit-card', 'mediopagos', 'Tarjetas, cuentas, efectivo', $contar(\App\Models\MedioPago::class)],
            ['Proveedores', 'fa-building-o', 'proveedores', 'Comercios, empresas y personas', $contar(\App\Models\Proveedore::class)],
        ],
        'Ingresos' => [
            ['Tipos de ingreso', 'fa-money', 'tipoingresos', 'Sueldo, arriendo, honorarios…', $contar(\App\Models\TipoIngreso::class)],
        ],
        'Compras' => [
            ['Productos', 'fa-cube', 'productos', 'Lo que compras habitualmente', $contar(\App\Models\Producto::class)],
            ['Categorías de productos', 'fa-folder-o', 'categorias', 'Para ordenar tus productos', $contar(\App\Models\Categoria::class)],
        ],
        'General' => [
            ['Estados', 'fa-flag-o', 'estados', 'Activo, confirmado… (comunes a todos)', \App\Models\Estado::count()],
            ['Mis invitados', 'fa-user-plus', 'usuarioacceso', 'Con quién compartes gastos', \App\Models\UserAcceso::where('user_id', $uid)->count()],
        ],
    ];
@endphp
<div class="container">
    <x-ui.pagina titulo="Configuración" subtitulo="Catálogos que usas al registrar gastos, ingresos y compras.">
        <style>
            .cfg-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(240px, 1fr)); gap:14px; margin-bottom:26px; }
            .cfg-item { display:flex; gap:14px; align-items:flex-start; background:#fff; border:1px solid var(--borde); border-radius:14px; padding:16px;
                        color:var(--texto); transition:border-color .15s, box-shadow .15s, transform .15s; }
            .cfg-item:hover { border-color:var(--acento); box-shadow:0 8px 24px rgba(79,70,229,.12); transform:translateY(-1px); color:var(--texto); }
            .cfg-icono { flex:none; width:40px; height:40px; border-radius:10px; background:var(--acento-suave); color:var(--acento);
                         display:inline-flex; align-items:center; justify-content:center; font-size:17px; }
            .cfg-item strong { display:block; font-size:15px; }
            .cfg-item small { display:block; color:var(--tenue); font-size:13px; margin-top:2px; }
            .cfg-conteo { margin-left:auto; font-size:12px; font-weight:700; background:#f1f5f9; color:#475569; border-radius:999px; padding:2px 9px; }
            .cfg-grupo { font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#94a3b8; margin:0 0 10px 2px; }
        </style>
        @foreach($grupos as $grupo => $items)
            <h3 class="cfg-grupo">{{ $grupo }}</h3>
            <div class="cfg-grid">
                @foreach($items as [$titulo, $icono, $ruta, $texto, $cantidad])
                    <a href="{{ url($ruta) }}" class="cfg-item">
                        <span class="cfg-icono"><i class="fa {{ $icono }}"></i></span>
                        <span>
                            <strong>{{ $titulo }}</strong>
                            <small>{{ $texto }}</small>
                        </span>
                        <span class="cfg-conteo">{{ $cantidad }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </x-ui.pagina>
</div>
@endsection
