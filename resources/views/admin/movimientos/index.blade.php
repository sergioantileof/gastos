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
                    <h3 class="card-title">Listado Movimientos</h3>  
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientodetalles/mes/'.date('Y-m-01', time())).'/0' }}" type="button" class="btn btn-secondary">
                      Ver Mes "{{date('Y-m', time())}}"
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/create') }}" type="button" class="btn btn-secondary">
                      Nuevo
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/exportar') }}" type="button" class="btn btn-secondary">
                      Exportar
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
                  <th>Medio Pago</th>
                  <th>Plazo</th>
                  <th>Total</th>
                  <th>Estado</th>
                  <th>Fecha</th>                  
                  <th>Edit</th>
                  <th>Ver</th>
                  <th>Detalle</th>
				  <th>Copiar</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
                  <td>{{ ucwords($dato->id) }}</td>
                  <td>{{ ucwords($dato->descripcion) }}</td>
                  <td>{{ ucwords($dato->categoria_gasto_descripcion) }}</td>
                  <td>{{ ucwords($dato->proveedor_descripcion) }}</td>
                  <td>{{ ucwords($dato->medio_pago_descripcion) }}</td>
                  <td>{{ ucwords($dato->plazo) }}</td>
                  <td>{{ ucwords($dato->total) }}</td>
                  <td>{{ ucwords($dato->estado_descripcion) }}</td>
                  <td>{{ $dato->created_at->format('d-m-Y H:i') }}</td>
                  <td>
                    <a href="{{ url('movimientos/edit/'.$dato->id) }}" title="Post: Editar">
                      <i class="fa fa-edit"></i>
                    </a> 
                  </td>
                  <td>
                    <a href="{{ url('movimientos/show/'.$dato->id) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td> 
                  <td>
                    <a href="{{ url('movimientodetalles/show/'.$dato->id) }}" title="Detalle">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td>
                  <td>
                    <a href="{{ url('movimientos/copiar/'.$dato->id) }}" title="Detalle">
                      <i class="fa fa-copy"></i>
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
                  <th>Medio Pago</th>
                  <th>Plazo</th>
                  <th>Total</th>
                  <th>Estado</th>
                  <th>Fecha</th>
                  <th>Edit</th>
                  <th>Ver</th>
                  <th>Detalle</th>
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