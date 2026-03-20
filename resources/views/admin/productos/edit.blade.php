@section('titulo', 'Editar Proveedor')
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
            <form action="{{ url('productos/update') }}" method="POST">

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
                    <label for="precio">Precio</label>
                    <input type="text" class="form-control" name="precio" id="precio" value="{{old('precio', $dato->precio)}}" required="true">
                      @error('precio')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror
                </div>

                <div class="form-group">
                @php
                    $categorias = DB::table("categorias")->get();
                @endphp
                  <label for="categoria_id">Categoría</label>
                  <select class="form-control" name="categoria_id" id="categoria_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($categorias as $categoria)
                      <option value="{{ $categoria->id }}" @if($categoria->id == $dato->categoria_id) selected="true"@endif>{{ ucwords($categoria->descripcion) }}</option>
                    @endforeach
                  </select>
                      @error('categorias_id')
                      <small>
                        <div class="alert alert-danger" role="alert">
                          {{$message}}
                        </div>
                      </small>
                      @enderror            
                </div>

                <div class="form-group">
                @php
                    $proveedores = DB::table("proveedores")->get();
                @endphp
                  <label for="proveedor_id">Proveedor</label>
                  <select class="form-control" name="proveedor_id" id="proveedor_id" style="width: 100%;">
                      <option value="" selected="true">Elegir....</option>
                    @foreach($proveedores as $proveedor)
                      <option value="{{ $proveedor->id }}" @if($proveedor->id == $dato->proveedor_id) selected="true"@endif>{{ ucwords($proveedor->descripcion) }}</option>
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
                @php
                    $estados = DB::table("estados")->get();
                @endphp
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

              <div class="row justify-content-between">
                  <div class="col-lg-6 text-center">
                    <a href="{{ url('productos') }}" type="button" class="btn btn-secondary">
                      Listado de Productos
                    </a> 
                  </div>
                  <div class="col-lg-6 text-center">
                    <input type="submit" class="btn btn-secondary" value=" Modificar Producto ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection