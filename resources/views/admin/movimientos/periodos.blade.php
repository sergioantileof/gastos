@section('titulo', 'Movimientos Períodos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <div class="row">

        @if(Session::has('mensaje'))
        <div class="row">
          <p class="alert {{ Session::get('alert-class', 'alert-success') }}">
            {{Session::get('mensaje') }}
          </p>  
        </div>
        @endif

        <div class="container-fluid" style="padding-top: 40px;">
          <div class="card">
            <div class="card-header" style="padding: 15px;">

              <div class="row justify-content-between">
                  <div class="col-lg-12 text-center">
                    <h3 class="card-title">Listado de Períodos</h3>  
                  </div>
			  </div>
			
			<p>&nbsp;</p>
			<p>&nbsp;</p>
			
              <div class="row justify-content-between">
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/proyeccion/tipgas') }}" type="button" class="btn btn-secondary">
                      Proyección 
					  <br>
					  Tipo Gasto
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/proyeccion/categ') }}" type="button" class="btn btn-secondary">
                      Proyección 
					  <br>
					  Categoría
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/proyeccion/medpag') }}" type="button" class="btn btn-secondary">
                      Proyección 
					  <br>
					  Medio Pago
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/create') }}" type="button" class="btn btn-secondary">
                      Nuevo Gasto
					  <br>
					  &nbsp;
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/exportar') }}" type="button" class="btn btn-secondary">
                      Exportar
					  <br>
					  &nbsp;
                    </a>
                  </div>				  
              </div>
            </div>

			<p>&nbsp;</p>
			
            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado3" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Período</th>
                  <th>Ingresos</th>
				  <th>Saldo</th>
				  <th>Total</th>
                  <th>User1</th>
                  <th>User2</th>
                  <th>User3</th>
                  <th>User4</th>
                  <th>User5</th>                  
                  <th>Ver</th>
                  <th>Confirmado</th>
				  <th>Resumen</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
                  <td>{{ ucwords($dato->periodo) }}</td>
                  <td>{{ ucwords($dato->ingreso) }}</td>
				  <td>
					@if( $dato->saldo < 0 ) 
						<span style="color:red;">{{ $dato->saldo }}</span>
					@else
						{{ $dato->saldo }}
					@endif
				  </td>
				  <td>{{ ucwords($dato->total) }}</td>
                  <td>{{ ucwords($dato->user1) }}</td>
                  <td>{{ ucwords($dato->user2) }}</td>
                  <td>{{ ucwords($dato->user3) }}</td>
                  <td>{{ ucwords($dato->user4) }}</td>
                  <td>{{ ucwords($dato->user5) }}</td>
                  <td>
                    <a href="{{ url('movimientodetalles/mes/'.$dato->periodo.'/0') }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td>
                  <td>
                    <a href="{{ url('movimientodetalles/mesEstado/4/'.$dato->periodo) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td> 
                  <td>
                    <a href="{{ url('movimientodetalles/mesResumen/'.$dato->periodo) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td> 
                </tr>
               @endforeach
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection