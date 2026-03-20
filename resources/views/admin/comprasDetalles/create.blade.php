@section('titulo', 'Crear Proveedor')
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

          <div class="card-body">
            <form action="{{ url('comprasDetalles/store') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
              <input type="hidden" name="estado_id" id="estado_id" value="1">
              <input type="hidden" name="compra_id" id="compra_id" value="{{ $id }}">
          
              <div class="card">
                <div class="card-header" style="padding-bottom: 25px;">
                  <div class="row justify-content-between">
                      <div class="col-lg-12">
                        <h3 class="card-title text text-center">Crea tu lista de compras</h3>  
                      </div>
                  </div>
                </div>
              </div>
              
              <div class="card-body">
              <table class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Producto</th>
                  <th>Cantidad</th>
                  <th>Precio</th>
                  <th>Total</th>
                 </tr>
                </thead>
                <tbody>
                @php
                    $i = 0;
                    $cant = count($comprasDetalles);
                    $productos = DB::table("productos")->orderBy("descripcion", "ASC")->get();
                @endphp

                @foreach( $comprasDetalles as $compraDetalle )
                <tr>
                  <td>
                    <input type="hidden" class="form-control" name="id[]" id="id_{{ $i }}" value="{{ $compraDetalle->id }}">
                    <select class="form-control producto" name="producto_id[]" id="producto_{{ $i }}">
                        <option value="" selected="true">Elegir....</option>
                      @foreach($productos as $producto)
                        <option value="{{ $producto->id }}" parametro="{{ $producto->precio }}" @if($producto->id == $compraDetalle->producto_id) selected="true"@endif>{{ ucwords($producto->descripcion) }}</option>
                      @endforeach
                    </select>  
                  </td>
                  <td><input type="text" class="form-control" name="cantidad[]" id="cantidad_{{ $i }}" value="{{ ucwords($compraDetalle->cantidad) }}"></td>
                  <td><input type="text" class="form-control" name="precio[]" id="precio_{{ $i }}" value="{{ ucwords($compraDetalle->precio) }}"></td>
                  <td><input type="text" class="form-control" name="total[]" id="total_{{ $i }}" value="{{ ucwords($compraDetalle->total) }}"></td>
                </tr>
                  @php
                      $i++;
                  @endphp
                @endforeach

                @for($i = $i ; $i <= ($cant + 10) ; $i++)
                <tr>
                  <td>
                    <input type="hidden" class="form-control" name="id[]" id="id_{{ $i }}" value="0">
                    <select class="form-control producto" name="producto_id[]" id="producto_{{ $i }}">
                        <option value="" selected="true">Elegir....</option>
                      @foreach($productos as $producto)
                        <option value="{{ $producto->id }}" parametro="{{ $producto->precio }}">{{ ucwords($producto->descripcion) }}</option>
                      @endforeach
                    </select>
                  </td>
                  <td><input type="text" class="form-control" name="cantidad[]" id="cantidad_{{ $i }}" value="1"></td>
                  <td><input type="text" class="form-control" name="precio[]" id="precio_{{ $i }}"></td>
                  <td><input type="text" class="form-control" name="total[]" id="total_{{ $i }}"></td>
                </tr>
                @endfor
                </tbody>
              </table>
            </div>

              <div class="row justify-content-between">
                  <div class="col-lg-6 text-center">
                    <a href="{{ url('compras') }}" type="button" class="btn btn-secondary">
                      Listado de Compras
                    </a> 
                  </div>
                  <div class="col-lg-6 text-center">
                    <input type="submit" class="btn btn-secondary" value=" Guardar Detalle Compra ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection