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

                <div class="card-body">

                  <div class="form-group">
                      <label for="id">Id</label>
                      <p>{{ucwords($estado->id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="descripcion">Descripción</label>
                      <p>{{ucwords($estado->descripcion)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="created_at">Fecha Cración</label>
                      <p>{{ucwords($estado->created_at)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="created_at">Fecha Actualización</label>
                      <p>{{ucwords($estado->updated_at)}}</p>
                  </div>

                </div>

              <div class="row justify-content-between">
                  <div class="col-lg-6 text-center">
                    <a href="{{ url('estados') }}" type="button" class="btn btn-secondary">
                      Listado de Estados
                    </a> 
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection