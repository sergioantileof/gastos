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

          <div class="card-body">
            <form action="{{ url('ingresos/store') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
              
              <div class="card-body">

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" value="{{old('descripcion')}}" required="true">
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
                    <label for="plazo">Plazo</label>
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
                    <label for="periodo_inicio">Período Inicio (AAA-MM-DD)</label>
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
                  <label for="tipo_gasto_id">Tipo Ingreso</label>
                  <select class="form-control" name="tipo_ingreso_id" id="tipo_ingreso_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($tipoIngresos as $tipoIngreso)
                      <option value="{{ $tipoIngreso->id }}">{{ucwords($tipoIngreso->descripcion)}}</option>
                    @endforeach
                  </select>
                      @error('tipo_ingreso_id')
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
                      <option value="{{ $proveedor->id }}">{{ucwords($proveedor->descripcion)}}</option>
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

              </div>

              <div class="row justify-content-between">
                
                <div class="col-md-12">&nbsp;</div>

                  <div class="col-lg-6 text-center pb-2">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado de Ingresos
                    </a> 
                  </div>
                  <div class="col-lg-6 text-center pb-2">
                    <input type="submit" class="btn btn-secondary" value=" Guardar Ingreso ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection