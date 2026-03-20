<header id="header">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">

            <div class="col-md-1 col-sm-12 col-xs-12">
                <!-- Logo -->
                <div class="logo">
                    &nbsp;
                </div>
                <!--/ End Logo -->
                <div class="mobile-nav"></div>
			</div>
                <div class="nav-area">
                    <!-- Main Menu -->
                    <nav class="mainmenu">
                        <div class="collapse navbar-collapse">

						@guest
							<ul class="nav navbar-nav menu">
								<li class="{{Request()->RouteIs('inicio') ? 'active' : '' }}">
									<a href="{{URL('/')}}"><i class="fa fa-user"></i>Acceder</a>
								</li>
								<li class="{{Request()->RouteIs('register') ? 'active' : '' }}">
									<a href="{{URL('register')}}"><i class="fa fa-user"></i>Regístrate</a>
								</li>
							</u>							
						@else
                            <ul class="nav navbar-nav menu">
                            <li class="{{Request()->RouteIs('configuraciones') ? 'active' : '' }}">
                                <a href="{{URL('configuraciones')}}">Configuraciones</a>
                            </li> 
                            <li class="{{Request()->RouteIs('compras') ? 'active' : '' }}">
                                <a href="{{URL('compras')}}">Compras</a>
                            </li> 
                            <li class="{{Request()->RouteIs('ingresos') ? 'active' : '' }}">
                                <a href="{{URL('ingresos')}}">Ingresos</a>
                            </li>
                            <li class="{{Request()->RouteIs('movimientos') ? 'active' : '' }}">
                                <a href="{{URL('movimientos')}}">Movimientos</a>
                            </li>
                            <li class="{{Request()->RouteIs('movimientos.periodos') ? 'active' : '' }}">
                                <a href="{{URL('movimientos/periodos')}}">Períodos</a>
                            </li>
                            <li class="{{Request()->RouteIs('movimientos.compartidos') ? 'active' : '' }}">
                                <a href="{{URL('movimientos/compartidos')}}">Compartidos</a>
                            </li>
                            <li class="{{Request()->RouteIs('usuarioacceso.invitados') ? 'active' : '' }}">
                                <a href="{{URL('usuarioacceso')}}">Invitados</a>
                            </li>
                            <li class="{{Request()->RouteIs('saldos') ? 'active' : '' }}">
                                <a href="{{URL('saldos')}}">Saldos</a>
                            </li>
							<li>
								<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
									<i class="fa fa-sign-out"></i> salir
								</a>
							</li>
							<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
								@csrf
							</form>
                            </ul>
						@endguest
                        </div>
                    </nav>
                    <!--/ End Main Menu -->
                </div>
            </div>
        </div>
    </div>
</header>