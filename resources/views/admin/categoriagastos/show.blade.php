@section('titulo', 'Mostrar Categoría Gastos')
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

                <div class="card-body">

                  <div class="form-group">
                      <label for="id">Id</label>
                      <p>{{ucwords($dato->id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="descripcion">Descripción</label>
                      <p>{{ucwords($dato->descripcion)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="estado_id">Estado</label>
                      <p>{{ucwords($dato->estado_id)}}</p>
                  </div>                  
                  <div class="form-group">
                      <label for="created_at">Fecha Cración</label>
                      <p>{{ucwords($dato->created_at)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="created_at">Fecha Actualización</label>
                      <p>{{ucwords($dato->updated_at)}}</p>
                  </div>

                </div>

              <div class="row justify-content-between">
                  <div class="col-lg-6 text-center">
                    <a href="{{ url('categoriagastos') }}" type="button" class="btn btn-secondary">
                      Listado de Categoría Gastos
                    </a> 
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection