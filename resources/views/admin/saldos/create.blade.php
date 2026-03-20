@section('titulo', 'Crear Tipo Gasto')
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
            <form action="{{ url('saldos/store') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
              
              <div class="card-body">

                <div class="form-group">
                    <label for="fecha">Fecha</label>
                    <input type="text" class="form-control" name="fecha" id="fecha" value="{{old('fecha', date('Y-m-d', time()) )}}" required="true">
                      @error('fecha')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                    <label for="monto">Monto</label>
                    <input type="text" class="form-control" name="monto" id="monto" value="{{old('monto')}}" required="true">
                      @error('monto')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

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
                @php
                    $instituciones = DB::table("instituciones")->get();
                @endphp
                  <label for="institucion_id">Institución</label>
                  <select class="form-control" name="institucion_id" id="estadinstitucion_ido_id" style="width: 100%;" required="true">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($instituciones as $institucion)
                      <option value="{{ $institucion->id }}">{{ ucwords($institucion->descripcion) }}</option>
                    @endforeach
                  </select>
                      @error('institucion_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div> 

                <div class="form-group">
                @php
                    $estados = DB::table("estados")->get();
                @endphp
                  <label for="estado_id">Estado</label>
                  <select class="form-control" name="estado_id" id="estado_id" style="width: 100%;" required="true">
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
                  <div class="col-lg-6 text-center">
                    <a href="{{ url('saldos') }}" type="button" class="btn btn-secondary">
                      Listado de Saldos
                    </a> 
                  </div>
                  <div class="col-lg-6 text-center">
                    <input type="submit" class="btn btn-secondary" value=" Guardar Saldo ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection