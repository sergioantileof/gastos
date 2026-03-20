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
            <form action="{{ url('usuarioacceso/store') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="user_id" id="user_id" value="{{$user->id}}">
              
              <div class="card-body">

                <div class="form-group">
                    <label for="user_invitado_id">Email Invitado</label>
                    <input type="text" class="form-control" name="user_invitado_id" id="user_invitado_id" value="{{old('user_invitado_id')}}" required="true">
                      @error('user_invitado_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                  <label for="campo">Nivel Usuario</label>
                  <select class="form-control" name="campo" id="campo" style="width: 100%;" required="true">
                      <option value="" selected="true">Elegir....</option>
                      <option value="user2_monto">Usuario 2</option>
                      <option value="user3_monto">Usuario 3</option>
                      <option value="user4_monto">Usuario 4</option>
                      <option value="user5_monto">Usuario 5</option>
                  </select>
                      @error('campo')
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
                    <a href="{{ url('usuarioacceso') }}" type="button" class="btn btn-secondary">
                      Listado de Usuario
                    </a> 
                  </div>
                  <div class="col-lg-6 text-center">
                    <input type="submit" class="btn btn-secondary" value=" Guardar Usuario Invitado ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection