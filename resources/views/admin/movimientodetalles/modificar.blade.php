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

	<form action="{{ url('movimientodetalles/updateModificar') }}" method="POST">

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
                    <a href="{{ url('movimientodetalles/show/'.$datos->id) }}" type="button" class="btn btn-secondary">
                      movimiento
                    </a>
                  </div>				  
                  <div class="col-lg-3 text-right">
                    <a href="{{ url('movimientodetalles/agregar/'.$datos->id) }}" type="button" class="btn btn-secondary">
                      agregar
                    </a>
                  </div>
                  <div class="col-lg-3 text-right">
                    <input type="submit" class="btn btn-secondary" value=" realizar Modificaciones ">
                  </div>				  
              </div>
			  
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Período</th>
                  <th>Monto</th>
                  <th>% User 1</th>
                  <th>% User 2</th>
                  <th>% User 3</th>
                  <th>% User 4</th>
				  <th>% User 5</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datoDetalles as $datoDetalle )
                <tr>
                  <td>
					{{ ucwords($datoDetalle->periodo) }}
					<input type="hidden" name="IdDetMov[]" value="{{$datoDetalle->id}}" />
				  </td>
                  <td>
					<input type="text" class="form-control" name="total[]" value="{{$datoDetalle->total}}" size="4" />
				  </td>
                  <td>
				  <input type="text" class="form-control" name="user1_porcentaje[]" value="{{$datoDetalle->user1_porcentaje}}" size="4" />
				  </td>
                  <td>
					<input type="text" class="form-control" name="user2_porcentaje[]" value="{{$datoDetalle->user2_porcentaje}}" size="4" />
				  </td>
                  <td>
					<input type="text" class="form-control" name="user3_porcentaje[]" value="{{$datoDetalle->user3_porcentaje}}" size="4" />
				  </td>
                  <td>
					<input type="text" class="form-control" name="user4_porcentaje[]" value="{{$datoDetalle->user4_porcentaje}}" size="4" />
				  </td>
                  <td>
					<input type="text" class="form-control" name="user5_porcentaje[]" value="{{$datoDetalle->user5_porcentaje}}" size="4" />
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