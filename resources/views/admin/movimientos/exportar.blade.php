@section('titulo', 'Crear Movimiento')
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
            <form action="{{ url('movimientos/exportarExcel') }}" method="POST">

              <input type="hidden" name="_token"  value="{{ csrf_token() }}">
              <input type="hidden" name="user_id" id="user_id" value="{{ \Auth::user()->id }}">
              
				<div class="card-body">

					<div class="form-group">
						<label for="archivo">Nombre Archivo</label>
							<input type="text" class="form-control" name="archivo" id="archivo" required="true">
								@error('archivo')
								<small>
									<div class="alert alert-danger" role="alert">
										{{$message}}
									</div>
								</small>
								@enderror
					</div>

					<div class="form-group">
						<label for="periodo_inicio">Período Inicio (AAAA-MM-DD)</label>
							<input type="text" class="form-control" name="periodo_inicio" id="periodo_inicio" value="{{old('periodo_inicio')}}" required="true">
								@error('periodo_inicio')
								<small>
									<div class="alert alert-danger" role="alert">
										{{$message}}
									</div>
								</small>
						@enderror
					</div>

					<div class="form-group">
						<label for="periodo_termino">Período Termino (AAAA-MM-DD)</label>
							<input type="text" class="form-control" name="periodo_termino" id="periodo_termino" value="{{old('periodo_termino')}}" required="true">
								<!--<p>Para definir como indefinido dejar vacío</p>-->
								@error('periodo_termino')
								<small>
									<div class="alert alert-danger" role="alert">
										{{$message}}
									</div>
								</small>
								@enderror
					</div> 

					<div class="form-group">
						<label for="informe">Informe</label>
							<select class="form-control" name="informe" id="informe" style="width: 100%;" required="true">
								<option value="" selected="true">Elegir....</option>
								<option value="movimientos">Movimientos</option>
								<option value="ingresos">Ingresos</option>
							</select>
								@error('informe')
								<small>
									<div class="alert alert-danger" role="alert">
										{{$message}}
									</div>
								</small>
						@enderror            
					</div>

				</div>

              <div class="row justify-content-between">
                
                <div class="col-md-12">&nbsp;</div>

                  <div class="col-lg-4 text-center pb-2">
                    <a href="{{ url('movimientos') }}" type="button" class="btn btn-secondary">
                      Listado de Movimientos
                    </a> 
                  </div>

                  <div class="col-lg-4 text-center pb-2">
                    <a href="{{ url('movimientos/periodos') }}" type="button" class="btn btn-secondary">
                      Listado de Periodos
                    </a> 
                  </div>
				  
                  <div class="col-lg-4 text-center pb-2">
                    <input type="submit" class="btn btn-secondary" value=" Exportar Excel ">
                  </div>
              </div>        
            </form>
          </div>

        </div><!-- /.container-fluid -->

    </div>
</div>
@endsection