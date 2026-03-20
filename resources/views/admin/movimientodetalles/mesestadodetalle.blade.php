@section('titulo', 'Detalle Movimientos Confirmados')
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
                  <div class="col-lg-12">
                    <h3 class="card-title">Movimientos Confirmados <strong class="text text-danger">{{$periodo}}</strong></h3>  
                  </div>
              </div>
            </div>

			<div class="card-header" style="padding: 15px;">
              <div class="row justify-content-between">
                  <div class="col-lg-2 text-right mb-1">
                    <a href="{{ url('movimientodetalles/mesResumen/'.$periodo) }}" type="button" class="btn btn-secondary">
                      Resumenes<br>&nbsp;
                    </a>
                  </div>
                  <div class="col-lg-2 text-right mb-1">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado<br>Movimientos
                    </a>
                  </div>
                  <div class="col-lg-2 text-right mb-1">
                    <a href="{{ url('movimientos/periodos') }}" type="button" class="btn btn-secondary">
                      Periodos
					  <br>
					  &nbsp;
                    </a>
                  </div>				  
                  <div class="col-lg-2 text-right mb-1">
                    <a href="{{ url('movimientodetalles/mesEstado/4/'.$periodo) }}" type="button" class="btn btn-secondary">
						Resumen
						<br>
						Confirmados
                    </a>
                  </div>
                  <div class="col-lg-2 text-right mb-1">
                    <a href="{{ url('movimientodetalles/mes/'.$periodo) }}" type="button" class="btn btn-secondary">
						detalle
						<br>
						{{$periodo}}
                    </a>
                  </div>

              </div>
            </div>			
            
            <hr>
            
            <div class="row">
              <div class="col-lg-12">
                <!-- /.card-header -->
                <div class="card-body">
                  <table id="TablaListado1" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                      <th>Medio de Pago</th>
                      <th>Monto</th>
                      <th>User 1</th>
                      <th>User 2</th>
                      <th>User 3</th>
                      <th>User 4</th>
					  <th>User 5</th>
                      <!--<th>Ver</th>-->
                     </tr>
                    </thead>
                    <tbody>
                   @php
                    $total_Suma = 0;
                    $user1_Suma = 0;
                    $user2_Suma = 0;
                    $user3_Suma = 0;
                    $user4_Suma = 0;
                    $user5_Suma = 0;
                   @endphp
                   @foreach( $datos as $datoDetalle )
                   @php
                    $total_Suma += $datoDetalle->total;
                    $user1_Suma += $datoDetalle->user1;
                    $user2_Suma += $datoDetalle->user2;
                    $user3_Suma += $datoDetalle->user3;
                    $user4_Suma += $datoDetalle->user4;
                    $user5_Suma += $datoDetalle->user5;
                   @endphp                   
                    <tr>
                      <td>{{ ucwords($datoDetalle->descripcion) }}</td>                  
                      <td>{{ number_format($datoDetalle->total, 0, ',', '.') }}</td>
                      <td>{{ number_format($datoDetalle->user1, 0, ',', '.') }}</td>
                      <td>{{ number_format($datoDetalle->user2, 0, ',', '.') }}</td>
                      <td>{{ number_format($datoDetalle->user3, 0, ',', '.') }}</td>
                      <td>{{ number_format($datoDetalle->user4, 0, ',', '.') }}</td>
					  <td>{{ number_format($datoDetalle->user5, 0, ',', '.') }}</td>
					  <!--
					  <td>
                        <a href="{{ url('movimientodetalles/mesEstadoDetalle/4/'.$datoDetalle->id.'/'.$periodo.'/') }}" title="Post: Editar">
                          <i class="fa fa-eye"></i>
                        </a> 
                      </td>
					  -->
                    </tr>
                   @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                      <th>Medio de Pago</th>
                      <th>{{number_format($total_Suma, 0, ',', '.')}}</th>
                      <th>{{number_format($user1_Suma, 0, ',', '.')}}</th>
                      <th>{{number_format($user2_Suma, 0, ',', '.')}}</th>
                      <th>{{number_format($user3_Suma, 0, ',', '.')}}</th>
                      <th>{{number_format($user4_Suma, 0, ',', '.')}}</th>
					  <th>{{number_format($user5_Suma, 0, ',', '.')}}</th>
                      <!--<th>Ver</th>-->
                    </tr>
                    </tfoot>
                  </table>
                </div>
                <!-- /.card-body -->
              </div>
            </div>

            <hr>

          </div>
        </div><!-- /.container-fluid -->




    </div>
</div>
@endsection