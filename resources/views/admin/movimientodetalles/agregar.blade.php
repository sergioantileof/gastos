@section('titulo', 'Crear Movimiento')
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

            <div class="card-header" style="padding: 15px;">
              <div class="row justify-content-between">
                  <div class="col-lg-6">
                    <h3 class="card-title">Movimiento: <strong class="text text-danger">{{$movimiento->descripcion}}</strong></h3>  
                  </div>
              </div>
            </div>




          <div class="card-body">
            <form action="{{ url('movimientodetalles/storeAgregar') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
			  <input type="hidden" name="movimiento_id" id="movimiento_id" value="{{ $movimiento->id }}">
			  <input type="hidden" name="descripcion" id="descripcion" value="{{ $movimiento->descripcion }}">
              
              <div class="card-body">

                <div class="form-group">
                    <label for="total">Total (valor mensual que se requiere registrar)</label>
                    <input type="text" class="form-control" name="total" id="total" value="{{old('total')}}" required="true">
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
                    <input type="text" class="form-control" name="plazo" id="plazo" value="{{old('plazo')}}" required="true">
                      @error('plazo')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="periodo_inicio">Período Inicio de Pago (AAAA-MM-DD)</label>
                    <input type="text" class="form-control" name="periodo_inicio" id="periodo_inicio" value="{{old('periodo_inicio')}}" required="true">
                      @error('periodo_inicio')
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
                      <option value="{{ $estado->id }}">{{ ucwords($estado->descripcion) }}</option>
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

                <div class="form-group">
                  <label for="estado_id">% Distribución Gasto</label>
                  <div class="col-md-12">
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user1_porcentaje" id="user1_porcentaje" value="{{old('user1_porcentaje', 100)}}" required="true" placeholder="% User 1">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user2_porcentaje" id="user2_porcentaje" value="{{old('user2_porcentaje')}}" placeholder="% User 2">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user3_porcentaje" id="user3_porcentaje" value="{{old('user3_porcentaje')}}" placeholder="% User 3">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user4_porcentaje" id="user4_porcentaje" value="{{old('user4_porcentaje')}}" placeholder="% User 4">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user5_porcentaje" id="user5_porcentaje" value="{{old('user5_porcentaje')}}" placeholder="% User 5">
                    </div>
                  </div>
                </div>  

              </div>

              <div class="row justify-content-between">
                
                <div class="col-md-12">&nbsp;</div>

                  <div class="col-lg-4 text-center pb-2">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado de Movimientos
                    </a> 
                  </div>
                  <div class="col-lg-4 text-center pb-2">
                    <a href="{{ url('movimientodetalles/show/'.$movimiento->id) }}" type="button" class="btn btn-secondary">
                      Movimiento
                    </a> 
                  </div>				  
                  <div class="col-lg-4 text-center pb-2">
                    <input type="submit" class="btn btn-secondary" value=" Guardar Movimiento ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection