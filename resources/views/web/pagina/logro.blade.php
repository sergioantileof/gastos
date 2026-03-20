@section('titulo', 'Logros ' . ucwords($cargo) )
@extends('principal')
@section('contenido')
<section id="my-timeline" class="section clearfix">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section-title">
                    <h1><span>logros del cargo: {{$cargo}}<i class="fa fa-history"></i></h1>
                    <!--<p>Te presento mi carrera y cursos realizados durante mi trayectoria<p>-->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="timeline">
                    <div class="timeline-inner">
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInLeft" data-wow-delay="0.4s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Mejoras Transversales</h2>
                                    <p>
                                        Definir un panel de control con indicadores que permiten medir la operación mensual y diaria de los procesos de Cobranza y Recaudación.
                                    </p>
                                    <p>
                                        Implementar mejoras en los sistemas para entregar información en el Front de la compañía y fomentar la auto atención, logrando optimizar los tiempos de respuesta de cara al cliente interno y/o externo.
                                    </p>
                                    <p>&nbsp;</p>
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline -->
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInRight" data-wow-delay="0.6s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Línea de negocio Colectivo</h2>
                                    <p>Disponibilizar información de primas pendientes y recaudadas en la web de la compañía para los corredores de seguros.</p>
                                    <p>Automatizar el proceso de cobranza de póliza colectivas.</p> 
                                    <p>Aumentar la efectividad de recaudación de 84% a 98%</p>
                                    <p>Disminuir días promedio de recuperación de primas de 50 a 36 días promedio.</p>
                                    <p>Disminuir provisión de 9% a 3% promedio la prima por cobrar.</p>
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline -->
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInLeft" data-wow-delay="0.4s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Línea de negocio Individuales</h2>
                                    <p>
                                        Automatización de proceso de recaudación de Previred, lo que permitió:
                                            <ul>
                                                <li>Disminuir el esfuerzo en HH</li>
                                                <li>Reducir el tiempo de ejecución del proceso.</li>
                                                <li>Rebajar el tiempo de imputación de las primas, de 5 días a 1 día.</li>
                                            </ul>
                                    </p>
                                    <p>
                                        Automatización de proceso de cobranza y recaudación PAC y PAT:
                                            <ul>
                                                <li>Disminución de HH invertidas en el proceso</li>
                                                <li>Mitigación de los riesgos inherentes a procesos manuales.</li>
                                            </ul>
                                    </p>
                                    <p>
                                        Implementa sistema para envío de notificaciones a clientes:
                                            <ul>
                                                <li>Notificaciones a clientes informando la no recaudación de su póliza descontada por algún proceso automático de cobro como el PAC, PAT y descuento Empleador.</li>
                                                <li>Mantener informado al cliente e invitarlo a pagar a través de vías de pago remota, botón de pago.</li>
                                            </ul>
                                    </p>                                    
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline -->
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInRight" data-wow-delay="0.6s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Línea de negocio Protección Familiar</h2>
                                    <p>
                                        Implementa modelo de recaudación colaborativo con la fuerza de venta:
                                            <ul>
                                                <li>Permite aumentar el seguimiento y cobranza de las primas no pagadas por empleadores.</li>
                                            </ul>
                                    </p> 
                                    <p>
                                        Digitalización y automatización del proceso de envío de cobranza a empleadores:
                                            <ul>
                                                <li>Elimina la impresión y despacho de nóminas a empleadores logrando una reducción de costos de MM$30 anuales.</li>
                                                <li>Elimina el costo asociado al proceso de impresión, mecanizado y distribución de la nómina.</li>
                                                <li>Se mantiene una tasa de entrega de correo del 97.5% versus la entrega efectiva del documento físico que era de 25%.</li>
                                            </ul>
                                    </p>                                     
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline -->
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInRight" data-wow-delay="0.6s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Mejorar proceso de imputación de prima</h2>
                                    <p>
                                        <ul>
                                            <li>Disminuye el tiempo de imputación de prima en la póliza de 7 días promedio a 2 días promedio.</li>
                                        </ul>
                                    </p> 
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline --> 
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInRight" data-wow-delay="0.6s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Pólizas con Ahorro Previsional Voluntario</h2>
                                    <p>
                                        Implementa gestión de cobranza de Traspasos IN
                                    </p> 
                                    <p>
                                        Disminución de tiempos de respuesta de 35 a 16 días promedio
                                    </p>                                     
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline --> 
                        <!-- Single Timeline -->
                        <div class="single-main wow fadeInRight" data-wow-delay="0.6s">
                            <div class="single-timeline">
                                <div class="single-content">
                                    <div class="date">
                                        <p><i class="fa fa-circle"></i></p>
                                    </div>
                                    <h2>Otras mejoras e implementaciones</h2>
                                    <p>
                                        En marzo de 2019 inicié la implementación de Trabajo HomeOffice en el área con éxito de implementación lo que permitió mantener una operación continúa durante el estallido social y aún mejor cuando nos enfrentamos a la pandemia que inició en marzo 2020.‑
                                    </p> 
                                    <p>
                                        En mis inicios en la compañía comencé con el diseño, programación, capacitación y puesta en marcha del sistema de gestión e información del área, llamado GEO, el que dio acceso a los usuarios a información actualizada de todos los estados de recaudación de los clientes, generando una disminución en las consultas internas, transformándose en un sistema de apoyo al negocio.
                                    </p>                                     
                                </div>
                            </div>
                        </div>
                        <!--/ End Single Timeline -->                                                                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection