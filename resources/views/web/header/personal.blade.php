@if( Request()->RouteIs('inicio') )
<section id="personal-area">
    <div class="personal-main">
        <div class="personal-single">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- Personal Text -->
                        <div class="personal-text">
                            <div class="my-info">
                                &nbsp;
                            </div>
                        </div>
                        <!--/ End Personal Text -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@else
{{-- La franja con imagen solo se muestra en las páginas públicas; en la app
     (usuario conectado) cada vista tiene su propio título bajo la navegación. --}}
@guest
<section id="personal-area-min">
    <div class="personal-main">
        <div class="personal-single">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- Personal Text -->
                        <div class="personal-text">
                            <div class="my-info">
                                <h1>{{Request()->Route()->getName()}}</h1>
                            </div>
                        </div>
                        <!--/ End Personal Text -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest
@endif
