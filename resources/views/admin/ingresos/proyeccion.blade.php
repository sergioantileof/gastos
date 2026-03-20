@section('titulo', 'Proyección de Gastos')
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
                    <h3 class="card-title">Proyección de Gasto {{date("Y-m-d", time())}}</h3>  
                  </div>
				  <!--
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientodetalles/mes') }}" type="button" class="btn btn-secondary">
                      Ver Mes
                    </a>
                  </div>
				  -->
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/periodos') }}" type="button" class="btn btn-secondary">
                      Periodos
                    </a>
                  </div>
                  <div class="col-lg-2 text-right">
                    <a href="{{ url('movimientos/create') }}" type="button" class="btn btn-secondary">
                      Nuevo Gasto
                    </a>
                  </div>
              </div>
            </div>
			@php
			$fecha = date("Y-m-01", time());
			@endphp
            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado" class="table table-bordered table-striped">
                <thead>
                <tr>
					<th>Medio Pago</th>
					<th>{{date("Y-m",strtotime($fecha."+ 0 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 1 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 2 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 3 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 4 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 5 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 6 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 7 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 8 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 9 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 10 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 11 month"))}}</th>
					<th>{{date("Y-m",strtotime($fecha."+ 12 month"))}}</th>
                 </tr>
                </thead>
                <tbody>
				@php
					$mes0 = 0;
					$mes1 = 0;
					$mes2 = 0;
					$mes3 = 0;
					$mes4 = 0;
					$mes5 = 0;
					$mes6 = 0;
					$mes7 = 0;
					$mes8 = 0;
					$mes9 = 0;
					$mes10 = 0;
					$mes11 = 0;
					$mes12 = 0;
				@endphp
               @foreach( $datos as $dato )
			   @php
				   $mes0 += $dato->mes0;
				   $mes1 += $dato->mes1;
				   $mes2 += $dato->mes2;
				   $mes3 += $dato->mes3;
				   $mes4 += $dato->mes4;
				   $mes5 += $dato->mes5;
				   $mes6 += $dato->mes6;
				   $mes7 += $dato->mes7;
				   $mes8 += $dato->mes8;
				   $mes9 += $dato->mes9;
				   $mes10 += $dato->mes10;
				   $mes11 += $dato->mes11;
				   $mes12 += $dato->mes12;
			   @endphp
                <tr>
                  <td>{{ ucwords($dato->descripcion) }}</td>
                  <td>{{ ucwords($dato->mes0) }}</td>
                  <td>{{ ucwords($dato->mes1) }}</td>
                  <td>{{ ucwords($dato->mes2) }}</td>
                  <td>{{ ucwords($dato->mes3) }}</td>
                  <td>{{ ucwords($dato->mes4) }}</td>
                  <td>{{ ucwords($dato->mes5) }}</td>
				  <td>{{ ucwords($dato->mes6) }}</td>
				  <td>{{ ucwords($dato->mes7) }}</td>
				  <td>{{ ucwords($dato->mes8) }}</td>
				  <td>{{ ucwords($dato->mes9) }}</td>
				  <td>{{ ucwords($dato->mes10) }}</td>
				  <td>{{ ucwords($dato->mes11) }}</td>
				  <td>{{ ucwords($dato->mes12) }}</td>
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Medio Pago</th>
                  <th>{{$mes0}}</th>
				  <th>{{$mes1}}</th>
                  <th>{{$mes2}}</th>
                  <th>{{$mes3}}</th>
                  <th>{{$mes4}}</th>
                  <th>{{$mes5}}</th>
				  <th>{{$mes6}}</th>
				  <th>{{$mes7}}</th>
				  <th>{{$mes8}}</th>
				  <th>{{$mes9}}</th>
				  <th>{{$mes10}}</th>
				  <th>{{$mes11}}</th>
				  <th>{{$mes12}}</th>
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