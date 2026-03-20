@section('titulo', 'Detalle Movimientos')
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

        @if(Session::has('mensajeErr'))
        <div class="row">
          <p class="alert {{ Session::get('alert-class', 'alert-danger') }}">
            {{Session::get('mensajeErr') }}
          </p>  
        </div>
        @endif

	<form action="{{ url('movimientodetalles/modificar') }}" method="POST">

	  <input type="hidden" name="_token"  value="{{ csrf_token() }}">
	  <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
	  <input type="hidden" name="movimiento_id" id="movimiento_id" value="{{ $datos->id }}">
	  <input type="hidden" name="descripcion" id="descripcion" value="{{ $datos->descripcion }}">

        <div class="container-fluid" style="padding-top: 40px;">
          <div class="card">
            <div class="card-header" style="padding: 15px;">
              <div class="row justify-content-between">
                  <div class="col-lg-12">
                    <h3 class="card-title">Detalle Movimientos <strong class="text text-danger">{{$datos->descripcion}}</strong></h3>  
                  </div>
			  </div>

			<p>&nbsp;</p>
            
			<div class="row justify-content-between">
                  <div class="col-lg-3 text-right">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado Movimientos
                    </a>
                  </div>
                  <div class="col-lg-3 text-right">
                    <a href="{{ url('movimientodetalles/agregar/'.$datos->id) }}" type="button" class="btn btn-secondary">
                      agregar
                    </a>
                  </div>
                  <div class="col-lg-3 text-right">
                    <input type="submit" class="btn btn-secondary" value=" Modificar ">
                  </div>				  
              </div>
			  
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Id</th>
                  <th>Período</th>
                  <th>Monto</th>
                  <th>% User 1</th>
                  <th>$ User 1</th>
                  <th>% User 2</th>
                  <th>$ User 2</th>
                  <th>% User 3</th>
                  <th>$ User 3</th>
                  <th>% User 4</th>
                  <th>$ User 4</th>
                  <th>Estado</th>
                  <th>Edit</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datoDetalles as $datoDetalle )
                <tr>
                  <td>
					<input type="checkbox" name="IdDetMov[]" value="{{$datoDetalle->id}}" />
				  </td>
                  <td>{{ ucwords($datoDetalle->periodo) }}</td>
                  <td>{{ number_format($datoDetalle->total, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user1_porcentaje, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user1_monto, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user2_porcentaje, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user2_monto, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user3_porcentaje, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user3_monto, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user4_porcentaje, 0, ',', '.') }}</td>
                  <td>{{ number_format($datoDetalle->user4_monto, 0, ',', '.') }}</td>
                  <td>{{ ucwords($datoDetalle->estado_id)}}</td>
                  <td>
                    <a href="{{ url('movimientodetalles/edit/'.$datoDetalle->movimiento_id.'/'.$datoDetalle->id) }}" title="Post: Editar">
                      <i class="fa fa-edit"></i>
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
	
	</form>
    
	</div>
</div>
@endsection