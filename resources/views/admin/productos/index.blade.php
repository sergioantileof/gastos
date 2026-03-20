@section('titulo', 'Proveedores')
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
                    <h3 class="card-title">Listado Productos</h3>  
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('productos/create') }}" type="button" class="btn btn-secondary">
                      Agregar Producto
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('compras') }}" type="button" class="btn btn-secondary">
                      Compras
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('categorias') }}" type="button" class="btn btn-secondary">
                      Categorías
                    </a>
                  </div>
              </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Id</th>
                  <th>Descripción</th>
                  <th>Categoría</th>
                  <th>Proveedor</th>
                  <th>Precio</th>
                  <th>Estado</th>
                  <th>Edit</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
                  <td>{{ ucwords($dato->id) }}</td>
                  <td>{{ ucwords($dato->descripcion) }}</td>
                  <td>{{ ucwords($dato->categoria) }}</td>
                  <td>{{ ucwords($dato->proveedor) }}</td>
                  <td>{{ number_format($dato->precio, 0, ',', '.') }}</td>
                  <td>{{ ucwords($dato->estado) }}</td>
                  <td>
                    <a href="{{ url('productos/edit/'.$dato->slug) }}" title="Post: Editar">
                      <i class="fa fa-edit"></i>
                    </a> 
                  </td>
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Id</th>
                  <th>Descripción</th>
                  <th>Categoría</th>
                  <th>Proveedor</th>
                  <th>Precio</th>
                  <th>Estado</th>
                  <th>Edit</th>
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