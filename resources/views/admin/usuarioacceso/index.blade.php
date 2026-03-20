@section('titulo', 'Tipos de Gastos')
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
          <div class="card">
            <div class="card-header" style="padding: 15px;">
              <div class="row justify-content-between">
                  <div class="col-lg-5">
                    <h3 class="card-title">Listado de Usuarios Invitados</h3>  
                  </div>
                  <div class="col-lg-6 text-right">
                    @if( count($datos) < 4 )
                    <a href="{{ url('usuarioacceso/create') }}" type="button" class="btn btn-secondary">
                      Nuevo
                    </a>
                    @endif
                  </div>
              </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Id</th>
                  <th>Usuario</th>
                  <th>Email</th>
                  <th>User</th>
                  <th>Estado</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
                  <td>{{ ucwords($dato->id) }}</td>
                  <td>{{ ucwords($dato->name) }} {{ ucwords($dato->apellido) }}</td>
                  <td>{{ $dato->email }}</td>
                  <td>{{ ucwords(str_replace("_monto", "", $dato->campo)) }}</td>
                  <td>{{ ucwords($dato->estado_descripcion) }}</td>
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Id</th>
                  <th>Usuario</th>
                  <th>Email</th>
                  <th>User</th>
                  <th>Estado</th>
                </tr>
                </tfoot>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection