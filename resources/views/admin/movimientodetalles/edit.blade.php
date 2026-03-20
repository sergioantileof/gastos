@section('titulo', 'Estados')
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

        <div class="row">
          <p class="alert alert-success">
            <strong>{{strtoupper($dato->descripcion)}}</strong>
          </p>  
        </div>


            <form action="{{ url('movimientodetalles/update') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="estado" value="{{$estado}}">
              <input type="hidden" name="id" value="{{$datoDetalles->id}}">
              <input type="hidden" name="movimiento_id" value="{{$dato->id}}">
			        <input type="hidden" name="periodo" value="{{$datoDetalles->periodo}}">
              <input type="hidden" name="user_id" value="{{ \Auth::user()->id }}">
              
              <div class="card-body">

                <div class="form-group">
                    <label for="total">Total</label>
                    <input type="text" class="form-control" name="total" id="total" value="{{old('total', $datoDetalles->total)}}" required="true">
                      @error('total')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="observacion">Observación</label>
                    <input type="text" class="form-control" name="observacion" id="observacion" value="{{old('observacion', $datoDetalles->observacion)}}">
                      @error('observacion')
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
                      <input type="text" class="form-control" name="user1_porcentaje" id="user1_porcentaje" value="{{old('user1_porcentaje', $datoDetalles->user1_porcentaje)}}" required="true" placeholder="% User 1">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user2_porcentaje" id="user2_porcentaje" value="{{old('user2_porcentaje', $datoDetalles->user2_porcentaje)}}" placeholder="% User 2">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user3_porcentaje" id="user3_porcentaje" value="{{old('user3_porcentaje', $datoDetalles->user3_porcentaje)}}" placeholder="% User 3">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user4_porcentaje" id="user4_porcentaje" value="{{old('user4_porcentaje', $datoDetalles->user4_porcentaje)}}" placeholder="% User 4">
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control" name="user5_porcentaje" id="user5_porcentaje" value="{{old('user5_porcentaje', $datoDetalles->user5_porcentaje)}}" placeholder="% User 4">
                    </div>
                  </div>
                </div>  

                <div class="form-group">
                    <label for="estado_id">Estado</label>
                    <select class="form-control" name="estado_id" id="estado_id" style="width: 100%;">
                        <option value="" selected="true">Elegir....</option>
                      @foreach($estados as $estado)
                        <option value="{{$estado->id}}" @if($estado->id == $datoDetalles->estado_id) selected="true"@endif>{{ ucwords($estado->descripcion) }}</option>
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

              <div class="row justify-content-between">
                  <div class="col-lg-4 text-center">
                    <a href="{{ url('movimientodetalles/show/'.$dato->id) }}" type="button" class="btn btn-secondary">
                      Listado de Detalles
                    </a> 
                  </div>
                  <div class="col-lg-4 text-right">
                    <a href="{{ url('movimientodetalles/mes/'.date('Y-m-01',time())) }}" type="button" class="btn btn-secondary">
                      Ver Mes
                    </a>
                  </div>
                  <div class="col-lg-4 text-center">
                    <input type="submit" class="btn btn-secondary" value=" Modificar Medio Pagos ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection