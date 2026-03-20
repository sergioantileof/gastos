@section('titulo', 'Movimientos')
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
                    <h3 class="card-title">Listado Compras</h3>  
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('compras/create') }}" type="button" class="btn btn-secondary">
                      Agregar Compra
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('productos') }}" type="button" class="btn btn-secondary">
                      Productos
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
                  <th>Fecha</th>
                  <th>Total</th>
                  <th>Proveedor</th>
                  <th>Estado</th>                  
                  <th>Edit</th>
                  <th>Productos</th>
                  <th>Copiar</th>
                </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
                  <td>{{ ucwords($dato->id) }}</td>
                  <td>{{ ucwords($dato->fecha) }}</td>
                  <td>{{ number_format($dato->total, 0, ',', '.') }}</td>
                  <td>{{ ucwords($dato->proveedor) }}</td>
                  <td>{{ ucwords($dato->estado) }}</td>
                  <td>
                    <a href="{{ url('compras/edit/'.$dato->id) }}" title="Compra: Editar">
                      <i class="fa fa-edit"></i>
                    </a> 
                  </td>
                  <td>
                    <a href="{{ url('comprasDetalles/create/'.$dato->id) }}" title="Compra: Editar">
                      <i class="fa fa-shopping-cart"></i>
                    </a> 
                  </td> 
                  <td>
                    <a href="{{ url('comprasDetalles/copiar/'.$dato->id) }}" title="Compra: Copiar">
                      <i class="fa fa-copy"></i>
                    </a> 
                  </td>
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Id</th>
                  <th>Fecha</th>
                  <th>Total</th>
                  <th>Proveedor</th>
                  <th>Estado</th>                  
                  <th>Edit</th>
                  <th>Productos</th>
                  <th>Copiar</th>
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