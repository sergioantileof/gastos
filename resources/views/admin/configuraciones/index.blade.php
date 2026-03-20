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
          <div class="card">
            <div class="card-header" style="padding: 15px;">
              <div class="row justify-content-between">
                  <div class="col-lg-5">
                    <h3 class="card-title">Listado de Configuraciones</h3>  
                  </div>
              </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Descripción</th>
                  <th>Ir</th>
                 </tr>
                </thead>
                <tbody>
                @if( \Auth::user()->id == 1 )
                <tr>
                  <td>Estados</td>
                  <td><a href="{{ url('estados') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                @endif
                <tr>
                  <td>Tipo de Ingresos</td>
                  <td><a href="{{ url('tipoingresos') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                <tr>
                  <td>Tipo de Gastos</td>
                  <td><a href="{{ url('tipogastos') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                <tr>
                  <td>Categoría de Gastos</td>
                  <td><a href="{{ url('categoriagastos') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                <tr>
                  <td>Proveedores</td>
                  <td><a href="{{ url('proveedores') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                <tr>
                  <td>Medios de Pagos</td>
                  <td><a href="{{ url('mediopagos') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                <tr>
                  <td>Productos</td>
                  <td><a href="{{ url('productos') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                <tr>
                  <td>Categorías</td>
                  <td><a href="{{ url('categorias') }}" type="button" class="btn btn-secondary">Acceder</a></td>         
                </tr>
                </tbody>
              </table>
            </div>
            <!-- /.card-body -->
          </div>
        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection