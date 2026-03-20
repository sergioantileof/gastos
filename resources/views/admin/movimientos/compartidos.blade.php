@section('titulo', 'Detalle Movimientos')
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
                  <div class="col-lg-6">
                    <h3 class="card-title">Detalle Movimientos</h3>  
                  </div>
                  <div class="col-lg-6 text-right">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado Movimientos
                    </a>
                  </div>
              </div>
            </div>

            <!-- /.card-header -->
            <div class="card-body">
              <table id="TablaListado" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Descripción</th>
                  <th>Período</th>
                  <th>Total</th>
                  <th>%</th>
                  <th>Monto</th>
                  <th>Estado</th>
                 </tr>
                </thead>
                <tbody>
               @foreach( $datoDetalles as $datoDetalle )
                <tr>
                  <td>{{ ucwords($datoDetalle->descripcion) }}</td>
                  <td>{{ ucwords($datoDetalle->periodo) }}</td>
                  <td>{{ number_format($datoDetalle->total, 0, ',', '.') }}</td>
                  <td>
                    @if( $campo == "user2_monto" )
                      {{ number_format($datoDetalle->user2_porcentaje, 0, ',', '.') }}
                    @elseif( $campo == "user3_monto" )
                      {{ number_format($datoDetalle->user3_porcentaje, 0, ',', '.') }}
                    @elseif( $campo == "user4_monto" )
                      {{ number_format($datoDetalle->user4_porcentaje, 0, ',', '.') }}
                    @elseif( $campo == "user5_monto" )
                      {{ number_format($datoDetalle->user5_porcentaje, 0, ',', '.') }}                                            
                    @endif
                  </td>
                  <td>
                    @if( $campo == "user2_monto" )
                      {{ number_format($datoDetalle->user2_monto, 0, ',', '.') }}
                    @elseif( $campo == "user3_monto" )
                      {{ number_format($datoDetalle->user3_monto, 0, ',', '.') }}
                    @elseif( $campo == "user4_monto" )
                      {{ number_format($datoDetalle->user4_monto, 0, ',', '.') }}
                    @elseif( $campo == "user5_monto" )
                      {{ number_format($datoDetalle->user5_monto, 0, ',', '.') }}
                    @endif
                  </td>
                  <td>{{ ucwords($datoDetalle->estado_descripcion)}}</td>
                </tr>
               @endforeach
                </tbody>
                <tfoot>
                <tr>
                  <th>Descripción</th>
                  <th>Período</th>
                  <th>Total</th>
                  <th>%</th>
                  <th>Monto</th>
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