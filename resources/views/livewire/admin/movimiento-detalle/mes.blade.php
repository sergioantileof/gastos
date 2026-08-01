<div class="row">

    @if(Session::has('mensaje'))
    <div class="row">
        <p class="alert {{ Session::get('alert-class', 'alert-success') }}">
        {{Session::get('mensaje') }}
        </p>  
    </div>
    @endif

    <div class="container-fluid" style="padding-top: 10px;">
        <div class="card">
        <div class="card-header" style="padding: 10px;">

            <div class="row">
            <div class="col-lg-12 text-center" style="padding-bottom: 30px;">
                <h3 class="card-title">Detalle Movimientos Período: <strong class="text text-danger">{{$periodo}}</strong></h3>  
            </div>
            </div>

            <div class="row justify-content-between">
            <div class="col-lg-3 text-right">
                <a href="{{ url('movimientos/periodos') }}" type="button" class="btn btn-secondary">
                periodos
                <br>
                &nbsp;
                </a>
            </div>				  
            <div class="col-lg-3 text-right">
                <a href="{{ url('movimientodetalles/mesResumen/'.$periodo) }}" type="button" class="btn btn-secondary">
                Resumenes
                <br>
                &nbsp;
                </a>
            </div>
            <div class="col-lg-3 text-right">
                <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                Listado
                <br>
                Movimientos
                </a>
            </div>
            <div class="col-lg-3 text-right">
                <a href="{{ URL::previous() }}" type="button" class="btn btn-secondary">
                volver
                <br>
                &nbsp;
                </a>
            </div>
            </div>
            
            <br>
            <br>
            
            <div class="row justify-content-between border">
                <div class="col-lg-4 text-right">
                <a href="{{ url('movimientodetalles/mes/'.$periodo.'/1') }}" type="button" class="btn btn-primary">
                    activos
                </a>
                </div>	

                <div class="col-lg-4 text-right">
                <a href="{{ url('movimientodetalles/mes/'.$periodo.'/4') }}" type="button" class="btn btn-primary">
                    confirmados
                </a>
                </div>	

                <div class="col-lg-4 text-right">
                <a href="{{ url('movimientodetalles/mes/'.$periodo.'/0') }}" type="button" class="btn btn-primary">
                    todos
                </a>
                </div>	
            </div>
        </div>

        <!-- /.card-header -->
        <div class="card-body">
            <table id="TablaListado3" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Gasto</th>
                        <th>Categoría</th>
                        <th>Medio Pago</th>
                        <th>Monto</th>
                        <th>$ User 1</th>
                        <th>$ User 2</th>
                        <th>$ User 3</th>
                        <th>$ User 4</th>
                        <th>$ User 5</th>				  
                        <th>Estado</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($datoDetalles as $datoDetalle)
                    <tr>
                        <td>{{ ucwords($datoDetalle->movimiento_descripcion) }}</td>
                        <td>{{ ucwords($datoDetalle->categoria_gasto_descripcion) }}</td>
                        <td>{{ ucwords($datoDetalle->medio_pago_descripcion) }}</td>
                        <td>{{ number_format($datoDetalle->total, 0, ',', '.') }}</td>
                        <td>{{ number_format($datoDetalle->user1_monto, 0, ',', '.') }}</td>
                        <td>{{ number_format($datoDetalle->user2_monto, 0, ',', '.') }}</td>
                        <td>{{ number_format($datoDetalle->user3_monto, 0, ',', '.') }}</td>
                        <td>{{ number_format($datoDetalle->user4_monto, 0, ',', '.') }}</td>
                        <td>{{ number_format($datoDetalle->user5_monto, 0, ',', '.') }}</td>				  
                        <td>{{ ucwords($datoDetalle->estado_descripcion)}}</td>
                        <td>
                            <a href="{{ url('movimientodetalles/edit/'.$datoDetalle->movimiento_id.'/'.$datoDetalle->id.'/'.$estado) }}" title="Post: Editar">
                                <i class="fa fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th>Gasto</th>
                        <th>Categoría</th>
                        <th>Medio Pago</th>
                        <th>Monto</th>
                        <th>$ User 1</th>
                        <th>$ User 2</th>
                        <th>$ User 3</th>
                        <th>$ User 4</th>
                        <th>$ User 5</th>				  
                        <th>Estado</th>
                        <th>Edit</th>
                    </tr>
                </tfoot>
            </table>
            {{-- @if($datoDetalles->hasPages())
                <div class="row pt-3">{{$datoDetalles->links()}}</div>
            @endif --}}
        </div>
        <!-- /.card-body -->
        </div>
    </div><!-- /.container-fluid -->

</div>