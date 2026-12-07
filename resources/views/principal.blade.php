<!DOCTYPE html>
<html class="no-js" lang="zxx">
    <head>
        @include('web.head.meta')
        @include('web.head.title')
        @include('web.head.css')
        @livewireStyles
    </head>
    <body>
    
        <!-- Preloader -->
        @include('web.header.preload')
        <!-- End Preloader -->
        
        <!-- Start Header -->
        @include('web.header.nav')
        <!--/ End Header -->
            
        <!-- Start Personal Area -->
        @include('web.header.personal')
        <!--/ End Personal Area -->
        

        <!-- Start About Me -->
        <!--include('web.pagina.sobremi')--> 
        @yield('contenido')
        <!--/ End About Me -->  
        
        <!-- Start Service -->
            <!--include('web.pagina.servicio')-->
        <!--/ End Service -->
        
        <!-- Start portfolio -->
        <!--include('web.pagina.portafolio')--> 
        <!--/ End portfolio -->
        
        <!-- Start Count Down -->
        <!--include('web.pagina.estadistica')--> 
        <!--/ End Count Down -->
        
        <!-- Start Timeline-->
        <!--include('web.pagina.trayectoria')-->   
        <!--/ End Timeline -->
        
        <!-- Start Pricing Table -->
        <!--include('web.pagina.precio')-->
        <!--/ End Pricing Table -->
        
        <!-- Start Testimonials -->
        <!--include('web.pagina.testimonio')-->
        <!--/ End Testimonials -->
        
        <!-- Start Blog -->
        <!--include('web.pagina.blog')-->
        <!--/ End Blog -->  
        

        <!-- Start Call To Action -->
        <!--/ End Call To Action -->
        
        <!-- Start Contact -->
        <!--include('web.pagina.contacto')-->
        <!--/ End Contact -->
        

        
        <!-- Footer Top -->
        <!-- include -->
		<!-- ('web.footer.suscribir') -->
        <!--/ End footer Top -->
    
        <!-- Start Footer -->
        @include('web.footer.copy')
        <!--/ End Footer -->
        
        <!-- Jquery -->
        @include('web.footer.js')

        <!-- Comportamiento común: buscar/ordenar tablas, confirmaciones -->
        <script src="{{ URL::asset('asset/js/app-ui.js') }}?v=1" data-cfasync="false"></script>

        <!-- Livewire + Alpine (con arranque seguro) -->
        @include('web.footer.livewire')

    </body>
</html>