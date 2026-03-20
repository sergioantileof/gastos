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
              <table id="TablaListado3" class="table table-bordered table-striped">
                <thead>
                <tr>
					<th>{{$titulo}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 0 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 1 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 2 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 3 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 4 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 5 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 6 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 7 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 8 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 9 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 10 month"))}}</th>
					<th>{{date("Ym",strtotime($fecha."+ 11 month"))}}</th>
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
					$filaSuma = 0;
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
				   $filaSuma = ($dato->mes0+$dato->mes1+$dato->mes2+$dato->mes3+$dato->mes4+$dato->mes5+$dato->mes6+$dato->mes7+$dato->mes8+$dato->mes9+$dato->mes10+$dato->mes11+$dato->mes12);
			   @endphp
			   @if( ($filaSuma > 0) )
                <tr>
                  <td>{{ ucwords($dato->descripcion) }}</td>
                  <td>
					<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 0 month')))}}">
						{{ number_format($dato->mes0, 0, ',', '.') }}
					</a>
				  </td>
                  <td>
					<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 1 month')))}}">					
						{{ number_format($dato->mes1, 0, ',', '.') }}
					</a>
				  </td>
                  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 2 month')))}}">
						{{ number_format($dato->mes2, 0, ',', '.') }}
					</a>
				  </td>
                  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 3 month')))}}">					
						{{ number_format($dato->mes3, 0, ',', '.') }}
					</a>
				  </td>
                  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 4 month')))}}">
						{{ number_format($dato->mes4, 0, ',', '.') }}
					</a>
				  </td>
                  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 5 month')))}}">				  
						{{ number_format($dato->mes5, 0, ',', '.') }}
					</a>
				  </td>
				  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 6 month')))}}">				  
						{{ number_format($dato->mes6, 0, ',', '.') }}
					</a>
				  </td>
				  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 7 month')))}}">				  
						{{ number_format($dato->mes7, 0, ',', '.') }}
					</a>
				  </td>
				  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 8 month')))}}">				  
						{{ number_format($dato->mes8, 0, ',', '.') }}
					</a>
				  </td>
				  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 9 month')))}}">				  
						{{ number_format($dato->mes9, 0, ',', '.') }}
					</a>
				  </td>
				  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 10 month')))}}">				  
						{{ number_format($dato->mes10, 0, ',', '.') }}
					</a>
				  </td>
				  <td>
				  	<a href="{{URL('movimientodetalles/detalle/'.$dato->id.'/'.$tipo.'/'.date('Ym01',strtotime($fecha.'+ 11 month')))}}">				  
						{{ number_format($dato->mes11, 0, ',', '.') }}
					</a>
				  </td>
                </tr>
				@endif
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Medio Pago</th>
                  <th>{{ number_format($mes0, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes1, 0, ',', '.') }}</th>
                  <th>{{ number_format($mes2, 0, ',', '.') }}</th>
                  <th>{{ number_format($mes3, 0, ',', '.') }}</th>
                  <th>{{ number_format($mes4, 0, ',', '.') }}</th>
                  <th>{{ number_format($mes5, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes6, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes7, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes8, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes9, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes10, 0, ',', '.') }}</th>
				  <th>{{ number_format($mes11, 0, ',', '.') }}</th>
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