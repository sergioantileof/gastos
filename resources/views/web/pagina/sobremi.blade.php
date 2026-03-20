@section('titulo', 'Inicio')
@extends('principal')
@section('contenido')
<section id="about-me" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 fix">
                <!-- About Tab -->
                <div class="tabs-main">
                    <!-- Tab Menu -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><span class="tooltips">Sobre Mi</span><a href="#welcome" role="tab" data-toggle="tab"><i class="fa fa-user"></i></a></li>
                        <li role="presentation"><span class="tooltips">Mis Datos</span><a href="#misdatos" role="tab" data-toggle="tab"><i class="fa fa-user"></i></a></li>
                        <li role="presentation"><span class="tooltips">Mis Habilidades</span><a href="#skill" role="tab"  data-toggle="tab"><i class="fa fa-rocket"></i></a></li>
                        <li role="presentation"><span class="tooltips">Por Qué Yo?</span><a href="#why" role="tab"  data-toggle="tab"><i class="fa fa-question"></i></a></li>
                        <li role="presentation"><span class="tooltips">Mi Visión</span><a href="#vision" role="tab"  data-toggle="tab"><i class="fa fa-graduation-cap"></i></a></li>
                    </ul>
                    <!--/ End Tab Menu -->
                    <div class="tab-content">
                        <!-- Single Tab -->
                        <div role="tabpanel" class="tab-pane fade in active" id="welcome">
                            <div class="about-text">
                                <h2 class="tab-title">Sobre Mi</h2>
                                <div class="row">
                                    <div class="col-md-4 col-sm-4 col-xs-12">
                                        <!-- About Image -->
                                        <div class="single-image">
                                            <img src="{{URL('asset/images/yo.jpg')}}" alt="">
                                        </div>
                                    </div>
                                    <!-- End About Image -->
                                    <div class="col-md-8 col-sm-12 col-xs-12">
                                        <div class="content">
                                            <p>
                                                Bienvenidos a mi sitio web. 
                                            </p>
                                            <p>
                                                Gracias por avisitar mi página web, te invito a conocerme. 
                                            </p>
                                            <p>
                                                Soy un profesional íntegro, contador auditor de profesión y me he dedicado en los últimos 10 años a la industria del Seguro de Vida, desempeñándome en distintos cargos. Actualmente lidero el área de Cobranza de la compañía de seguros <strong>Seguros Vida Security Previsión S.A.</strong>.
                                            </p>
                                            <p>
                                                Tengo más de 6 años de experiancia en la gestión de cuentas por cobrar de la compañía, liderando un equipo de 12 personas.
                                            </p>
                                        </div>
                                        <div class="social">
                                            <ul>
                                                <li>
                                                    <a href="https://www.facebook.com/antileofuentes" target="_blank">
                                                        <i class="fa fa-facebook"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://twitter.com/santileo69" target="_blank">
                                                        <i class="fa fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://www.instagram.com/antileofuentes" target="_blank">
                                                        <i class="fa fa-instagram"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://www.linkedin.com/in/sergio-antileo-fuentes-84a40b26/" target="_blank">
                                                        <i class="fa fa-linkedin"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Tab -->

                        <!-- Single Tab -->
                        <div role="tabpanel" class="tab-pane fade" id="misdatos">
                            <div class="about-text">
                                <h2 class="tab-title">Mis Datos</h2>
                                <div class="row">
                                    <div class="col-md-4 col-sm-4 col-xs-12">
                                        <!-- About Image -->
                                        <div class="single-image">
                                            <img src="{{URL('asset/images/yo.jpg')}}" alt="">
                                        </div>
                                    </div>
                                    <!-- End About Image -->
                                    <div class="col-md-8 col-sm-12 col-xs-12">
                                        <div class="content">
                                            <p>
                                                Nombre : Sergio Andrés Antileo Fuentes
                                            </p>
                                            <p>
                                                Email: sergio@antileo.cl 
                                            </p>
                                            <p>
                                                Dirección: Mar Egeo 307, Quilicura, Santiago
                                            </p>
                                            <p>
                                                Celular: +56 9 6159 8728
                                            </p>
                                            <p>
                                                <a href="{{URL('descargar')}}" class="btn btn-primary">Descargar CV</a>
                                            </p>
                                        </div>
                                        <div class="social">
                                            <ul>
                                                <li>
                                                    <a href="https://www.facebook.com/antileofuentes" target="_blank">
                                                        <i class="fa fa-facebook"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://twitter.com/santileo69" target="_blank">
                                                        <i class="fa fa-twitter"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://www.instagram.com/antileofuentes" target="_blank">
                                                        <i class="fa fa-instagram"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://www.linkedin.com/in/sergio-antileo-fuentes-84a40b26/" target="_blank">
                                                        <i class="fa fa-linkedin"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                            <p>&nbsp;</p>
                                            <p>&nbsp;</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Tab -->

                        <!-- Single Tab -->
                        <div role="tabpanel" class="tab-pane fade" id="skill">
                            <h2 class="tab-title">Mis Habilidades</h2>
                            <div class="row">               
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Liderazgo</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" style="width: 90%;"><span>90%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Excel</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" style="width: 95%;"><span>95%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>                                
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Diseño Web</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" style="width: 25%;"><span>25%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Desarrollo Web</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="79" aria-valuemin="0" aria-valuemax="100" style="width: 80%;"><span>80%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Lenguaje PHP</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 90%;"><span>90%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Lenguaje SQL</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100" style="width: 95%;"><span>95%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Lenguaje HTML5</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width: 70%;"><span>70%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Lenguaje Javascript</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100" style="width: 65%;"><span>65%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Framework Laravel</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100" style="width: 80%;"><span>80%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <!-- Single Skill -->
                                    <div class="single-skill">
                                        <div class="skill-info">
                                            <h4>Framework jQuery</h4>
                                        </div>
                                        <div class="progress">
                                          <div class="progress-bar" role="progressbar" aria-valuenow="79" aria-valuemin="0" aria-valuemax="100" style="width: 70%;"><span>70%</span></div>
                                        </div>
                                    </div>
                                    <!--/ End Single Skill -->
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Tab -->
                        <!-- Single Tab -->
                        <div role="tabpanel" class="tab-pane fade" id="why">
                            <div class="about-text">
                                <h2 class="tab-title">Por Qué Yo?</h2>
                                <div class="content">
                                    <p>
                                        Soy un profesional con una alta capacidad de trabajo bajo presión, 100% orientado al cumplimiento de objetivos. Me gusta enfrentarme constantemente a nuevos desafíos que me saquen de mi zona de confort y me obliguen a desafiar mis habilidades. 
                                    </p>
                                    <p>
                                        Enfrento los desafíos con metodologías de trabajo ágiles, creo fuertemente en que cada proyectos que enfrento debe terminar en un producto de alta calidad.
                                    </p>

                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Tab -->
                        <!-- Single Tab -->
                        <div role="tabpanel" class="tab-pane fade" id="vision">
                            <div class="about-text">
                                <h2 class="tab-title">Mi Propósito</h2>
                                <div class="content">
                                    <p>
                                        Mi propósito es estar en un constante crecimiento profesional que permita entregar a las organizaciones lo mejor de mis habilidades y que se transformen en cumplimiento de metas y objetivos. 
                                    </p>
                                    <p>
                                        Me caracterizo por tener una visión con foco 100% en el cliente. Creo fuertemente que todas las acciones que hacemos o que dejemos de hacer repercutirán fuertemente en la experiencia del cliente.
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                    <p>
                                        &nbsp;
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Tab -->
                    </div>
                </div>
                <!--/ End About Tab -->
            </div>
        </div>
    </div>
</section>
@endsection