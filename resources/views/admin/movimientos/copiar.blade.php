@section('titulo', 'Editar Movimiento')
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

          <div class="card-body">
            <form action="{{ url('movimientos/copiarStore') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="id" id="id" value="{{$dato->id}}">
              <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
              
              <div class="card-body">

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" value="{{old('descripcion', $dato->descripcion)}}" required="true">
                      @error('descripcion')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="total">Total</label>
                    <input type="text" class="form-control" name="total" id="total" value="{{old('total', $dato->total)}}" required="true">
                      @error('total')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="plazo">Plazo (Meses)</label>
                    <input type="text" class="form-control" name="plazo" id="plazo" value="{{old('plazo', $dato->plazo)}}" required="true">
                      @error('plazo')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="dia_vence">Día Vencimiento (1 al 31)</label>
                    <input type="text" class="form-control" name="dia_vence" id="dia_vence" value="{{old('dia_vence', $dato->dia_vence)}}" required="true">
                      @error('dia_vence')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha Gasto</label>
                    <input type="date" class="form-control" name="fecha" id="fecha" value="{{old('fecha', $dato->fecha)}}" required="true">
                      @error('fecha')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="periodo_inicio">Período Inicio de Pago (AAAA-MM-DD)</label>
                    <input type="text" class="form-control" name="periodo_inicio" id="periodo_inicio" value="{{old('periodo_inicio', $dato->periodo_inicio)}}" required="true">
                      @error('periodo_inicio')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="periodo_termino">Período Termino de Pago (AAAA-MM-DD)</label>
                    <input type="text" class="form-control" name="periodo_termino" id="periodo_termino" value="{{old('periodo_termino', $dato->periodo_termino)}}" required="true">
                    <p>Para definir como indefinido dejar vacío</p>
                      @error('periodo_termino')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>                                

                <div class="form-group">
                  <label for="tipo_gasto_id">Tipo Gasto</label>
                  <select class="form-control" name="tipo_gasto_id" id="tipo_gasto_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($tipoGastos as $tipoGasto)
                      <option value="{{ $tipoGasto->id }}" @if($tipoGasto->id == $dato->tipo_gasto_id) selected="true" @endif>{{ucwords($tipoGasto->descripcion)}}</option>
                    @endforeach
                  </select>
                      @error('tipo_gasto_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div>

                <div class="form-group">
                  <label for="categoria_gasto_id">Categoría Gasto</label>
                  <select class="form-control" name="categoria_gasto_id" id="categoria_gasto_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($categoriaGastos as $categoriaGasto)
                      <option value="{{ $categoriaGasto->id }}" @if($categoriaGasto->id == $dato->categoria_gasto_id) selected="true" @endif>{{ucwords($categoriaGasto->descripcion)}}</option>
                    @endforeach
                  </select>
                      @error('categoria_gasto_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div>

                <div class="form-group">
                  <label for="proveedor_id">Proveedores</label>
                  <select class="form-control" name="proveedor_id" id="proveedor_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($proveedores as $proveedor)
                      <option value="{{ $proveedor->id }}" @if($proveedor->id == $dato->proveedor_id) selected="true" @endif>{{ucwords($proveedor->descripcion)}}</option>
                    @endforeach
                  </select>
                      @error('proveedor_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div>

                <div class="form-group">
                  <label for="medio_pago_id">Medio Pago</label>
                  <select class="form-control" name="medio_pago_id" id="medio_pago_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($medioPagos as $medioPago)
                      <option value="{{ $medioPago->id }}" @if($medioPago->id == $dato->medio_pago_id) selected="true" @endif>{{ucwords($medioPago->descripcion)}}</option>
                    @endforeach
                  </select>
                      @error('medio_pago_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div>

              <div class="form-group">
                  <label for="estado_id">Estado</label>
                  <select class="form-control" name="estado_id" id="estado_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($estados as $estado)
                      <option value="{{$estado->id}}" @if($estado->id == $dato->estado_id) selected="true"@endif>{{ ucwords($estado->descripcion) }}</option>
                    @endforeach
                  </select>
                      @error('estado_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div>

              </div>

		<div class="row">
			<div class="col-md-12">
                <div class="form-group">
                  <label for="estado_id">% Distribución Gasto</label>
                  <div class="col-md-12">
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user1_porcentaje" id="user1_porcentaje" value="{{old('user1_porcentaje', $movDet->user1_porcentaje)}}" required="true" placeholder="% User 1">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user2_porcentaje" id="user2_porcentaje" value="{{old('user2_porcentaje', $movDet->user2_porcentaje)}}" placeholder="% User 2">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user3_porcentaje" id="user3_porcentaje" value="{{old('user3_porcentaje', $movDet->user3_porcentaje)}}" placeholder="% User 3">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user4_porcentaje" id="user4_porcentaje" value="{{old('user4_porcentaje', $movDet->user4_porcentaje)}}" placeholder="% User 4">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user5_porcentaje" id="user5_porcentaje" value="{{old('user5_porcentaje', $movDet->user5_porcentaje)}}" placeholder="% User 4">
                    </div>
                  </div>
                </div>
			</div>
		</div>			
	
		<p>&nbsp;</p>
		<p>&nbsp;</p>

		<div class="row justify-content-between">
		
		  <div class="col-lg-6 text-center">
			<a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
			  Listado de Movimientos
			</a> 
		  </div>
		  <div class="col-lg-6 text-center mt-1">
			<input type="submit" class="btn btn-secondary" value=" Copiar Movimiento ">
		  </div>

		</div>
		  
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection