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
                    <h3 class="card-title">Listado de Ingresos</h3>  
                  </div>
                  <div class="col-lg-2 text-right">
                    <!--
					<a href="{{ url('movimientodetalles/mes/'.date('Y-m-01', time())) }}" type="button" class="btn btn-secondary">
                      Ver Mes "{{date('Y-m', time())}}"
                    </a>
					-->
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('ingresos/create') }}" type="button" class="btn btn-secondary">
                      Nuevo ingreso
                    </a>
                  </div>
              </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado" class="table table-bordered table-striped">
                <thead>
                <tr>
				  <th>Período</th>
                  <th>Descripción</th>
                  <th>Proveedor</th>
                  <th>Total</th>
                  <th>Estado</th>                  
                  <th>Edit</th>
                  <th>Ver</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
				  <td>{{ $dato->periodo_inicio }}</td>
                  <td>{{ ucwords($dato->descripcion) }}</td>
                  <td>{{ ucwords($dato->proveedor_descripcion) }}</td>
                  <td>{{ ucwords($dato->total) }}</td>
                  <td>{{ ucwords($dato->estado_descripcion) }}</td>
                  <td>
                    <a href="{{ url('ingresos/edit/'.$dato->id) }}" title="Post: Editar">
                      <i class="fa fa-edit"></i>
                    </a> 
                  </td>
                  <td>
                    <a href="{{ url('ingresos/show/'.$dato->id) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td> 
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
				  <th>Período</th>
                  <th>Descripción</th>
                  <th>Proveedor</th>
                  <th>Total</th>
                  <th>Estado</th>
                  <th>Edit</th>
                  <th>Ver</th>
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