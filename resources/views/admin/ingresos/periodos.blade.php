@section('titulo', 'Movimientos Períodos')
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
                    <h3 class="card-title">Listado de Períodos</h3>  
                  </div>
				  <!--
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientodetalles/mes') }}" type="button" class="btn btn-secondary">
                      Ver Mes
                    </a>
                  </div>
				  -->
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/proyeccion') }}" type="button" class="btn btn-secondary">
                      Proyección
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/create') }}" type="button" class="btn btn-secondary">
                      Nuevo Gasto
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
                  <th>Total</th>
                  <th>User1</th>
                  <th>User2</th>
                  <th>User3</th>
                  <th>User4</th>
                  <th>User5</th>                  
                  <th>Ver</th>
                  <th>Confirmado</th>
				  <th>Resumen</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datos as $dato )
                <tr>
                  <td>{{ ucwords($dato->periodo) }}</td>
                  <td>{{ ucwords($dato->total) }}</td>
                  <td>{{ ucwords($dato->user1) }}</td>
                  <td>{{ ucwords($dato->user2) }}</td>
                  <td>{{ ucwords($dato->user3) }}</td>
                  <td>{{ ucwords($dato->user4) }}</td>
                  <td>{{ ucwords($dato->user5) }}</td>
                  <td>
                    <a href="{{ url('movimientodetalles/mes/'.$dato->periodo) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td>
                  <td>
                    <a href="{{ url('movimientodetalles/mesEstado/4/'.$dato->periodo) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td> 
                  <td>
                    <a href="{{ url('movimientodetalles/mesResumen/'.$dato->periodo) }}" title="Post: Editar">
                      <i class="fa fa-eye"></i>
                    </a> 
                  </td> 
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Período</th>
                  <th>Total</th>
                  <th>User1</th>
                  <th>User2</th>
                  <th>User3</th>
                  <th>User4</th>
                  <th>User5</th>                  
                  <th>Ver</th>
                  <th>Confirmado</th>
				  <th>Resumen</th>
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