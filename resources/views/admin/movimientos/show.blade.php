@section('titulo', 'Mostrar Movimiento')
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

                <div class="card-body">

                  <div class="form-group">
                      <label for="id">Id</label>
                      <p>{{ucwords($dato->id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="descripcion">Descripción</label>
                      <p>{{ucwords($dato->descripcion)}}</p>
                  </div>
                  
                  <div class="form-group">
                      <label for="tipo_gasto_id">Tipo Gasto</label>
                      <p>{{ucwords($dato->tipo_gasto_id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="categoria_gasto_id">Categoría Gasto</label>
                      <p>{{ucwords($dato->categoria_gasto_id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="proveedor_id">Proveedor</label>
                      <p>{{ucwords($dato->proveedor_id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="medio_pago_id">Medio Pago</label>
                      <p>{{ucwords($dato->medio_pago_id)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="plazo">Plazo</label>
                      <p>{{ucwords($dato->plazo)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="total">Total</label>
                      <p>{{ucwords($dato->total)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="dia_vence">Dia Vencimiento</label>
                      <p>{{ucwords($dato->dia_vence)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="periodo_inicio">Período Inicio</label>
                      <p>{{ucwords($dato->periodo_inicio)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="periodo_termino">Período Termino</label>
                      <p>{{ucwords($dato->periodo_termino)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="estado_id">Estado</label>
                      <p>{{ucwords($dato->estado_id)}}</p>
                  </div>                  
                  <div class="form-group">
                      <label for="created_at">Fecha Cración</label>
                      <p>{{ucwords($dato->created_at)}}</p>
                  </div>
                  <div class="form-group">
                      <label for="created_at">Fecha Actualización</label>
                      <p>{{ucwords($dato->updated_at)}}</p>
                  </div>

                </div>

              <div class="row justify-content-between">
                  <div class="col-lg-6 text-center">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado de Movimientos
                    </a> 
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection