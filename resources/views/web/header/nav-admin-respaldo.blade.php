<style type="text/css">
    a.link {
        background: #353535;
        color: #FFF;
        margin: 3px 3px;
        border-radius: 10px;
    }
    a:hover.link {
        background: #353535;
        color: #FFF;
    }
</style>
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12" style="border:1px solid #999999;">
            <div class="nav-area">
                <!-- Main Menu -->
                <nav class="mainmenu">
                    <div class="collapse navbar-collapse">
                        <ul class="nav navbar-nav menu">
                            @if( \Auth::user()->id == 1 )
                            <li class="{{Request()->RouteIs('estados') ? 'active' : '' }}">
                                <a class="link" href="{{URL('estados')}}"></i> Estados</a>
                            </li>
                            @endif
                            <li class="{{Request()->RouteIs('tipo.ingresos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('tipoingresos')}}">Tipo Ingresos</a>
                            </li> 
                            <li class="{{Request()->RouteIs('tipo.gastos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('tipogastos')}}">Tipo Gastos</a>
                            </li> 
                            <li class="{{Request()->RouteIs('categoria.gastos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('categoriagastos')}}">Categoría Gastos</a>
                            </li>
                            <li class="{{Request()->RouteIs('proveedores') ? 'active' : '' }}">
                                <a class="link" href="{{URL('proveedores')}}">Proveedores</a>
                            </li>
                            <li class="{{Request()->RouteIs('mediopagos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('mediopagos')}}">Medio Pagos</a>
                            </li>
                            <li class="{{Request()->RouteIs('ingresos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('ingresos')}}">Ingresos</a>
                            </li>
                            <li class="{{Request()->RouteIs('movimientos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('movimientos')}}">Movimientos</a>
                            </li>
                            <li class="{{Request()->RouteIs('movimientos.periodos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('movimientos/periodos')}}">Períodos</a>
                            </li>
                            <li class="{{Request()->RouteIs('movimientos.compartidos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('movimientos/compartidos')}}">Compartidos</a>
                            </li>
                            <li class="{{Request()->RouteIs('usuarioacceso.invitados') ? 'active' : '' }}">
                                <a class="link" href="{{URL('usuarioacceso')}}">Invitados</a>
                            </li>
                            <li class="{{Request()->RouteIs('saldos') ? 'active' : '' }}">
                                <a class="link" href="{{URL('saldos')}}">Saldos</a>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!--/ End Main Menu -->
            </div>
        </div>
    </div>
</div>