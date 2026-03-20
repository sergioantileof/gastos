@section('titulo', 'Portafolio')
@extends('principal')
@section('contenido')
<section id="portfolio" class="section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section-title">
                    <h1><span>My</span> Portfolio<i class="fa fa-briefcase"></i></h1>
                    <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using</p>
                </div>
            </div>
        </div>
                
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <!-- portfolio Nav -->
                <div class="portfolio-nav">
                    <ul>
                        <li class="active" data-filter="*"><span>06</span><i class="fa fa-tasks"></i>All Works</li>
                        <li data-filter=".development"><span>03</span><i class="fa fa-pencil"></i>Web Development</li>
                        <li data-filter=".design"><span>02</span><i class="fa fa-paint-brush"></i>Web Design</li>
                        <li data-filter=".html5"><span>03</span><i class="fa fa-html5"></i>HTML5</li>
                        <li data-filter=".wordpress"><span>02</span><i class="fa fa-wordpress"></i>Wordpress</li>
                    </ul>
                </div>
                <!--/ End portfolio Nav -->
            </div>
        </div>
                
        <div class="portfolio-inner">
            <div class="row stylex">    
                <div class="isotop-active">
                    <!-- Single portfolio -->
                    <div class="mix development html5 col-md-4 col-sm-6 col-xs-12 col-fix ">
                        <div class="portfolio-single">
                            <div class="portfolio-head">
                                <img src="http://via.placeholder.com/1500x1000" alt=""/>
                            </div>
                            <div class="portfolio-hover">
                                <h4><span>Web Design</span><a href="#">Project Name Here</a></h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum tincidunt vulputate. </p>
                                <div class="button">
                                    <a data-fancybox="gallery" href="http://via.placeholder.com/1500x1000"><i class="fa fa-search"></i></a>
                                    <a href="portfolio-single.html" class="primary"><i class="fa fa-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ End portfolio -->                 
                    <!-- Single portfolio -->
                    <div class="mix design development col-md-4 col-sm-6 col-xs-12 col-fix">
                        <div class="portfolio-single">
                            <div class="portfolio-head">
                                <img src="http://via.placeholder.com/1500x1000" alt=""/>
                            </div>
                            <div class="portfolio-hover">
                                <h4><span>Html Website</span><a href="#">Project Name Here</a></h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum tincidunt vulputate. </p>
                                <div class="button">
                                    <a data-fancybox="gallery" href="http://via.placeholder.com/1500x1000"><i class="fa fa-search"></i></a>
                                    <a href="portfolio-single.html" class="primary"><i class="fa fa-link"></i></a>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <!--/ End portfolio -->
                
                    <!-- Single portfolio -->
                    <div class="mix wordpress html5 col-md-4 col-sm-6 col-xs-12 col-fix">
                        <div class="portfolio-single">
                            <div class="portfolio-head">
                                <img src="http://via.placeholder.com/1500x1000" alt=""/>
                            </div>
                            <div class="portfolio-hover">
                                <h4><span>Wordpress</span><a href="#">Project Name Here</a></h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum tincidunt vulputate. </p>
                                <div class="button">
                                    <a data-fancybox="gallery" href="http://via.placeholder.com/1500x1000"><i class="fa fa-search"></i></a>
                                    <a href="portfolio-single.html" class="primary"><i class="fa fa-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ End portfolio -->
                    <!-- Single portfolio -->
                    <div class="mix wordpress col-md-4 col-sm-6 col-xs-12 col-fix">
                        <div class="portfolio-single">
                            <div class="portfolio-head">
                                <img src="http://via.placeholder.com/1500x1000" alt=""/>
                            </div>
                            <div class="portfolio-hover">
                                <h4><span>Wordpress</span><a href="#">Project Name Here</a></h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum tincidunt vulputate. </p>
                                <div class="button">
                                    <a data-fancybox="gallery" href="http://via.placeholder.com/1500x1000"><i class="fa fa-search"></i></a>
                                    <a href="portfolio-single.html" class="primary"><i class="fa fa-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ End portfolio --> 
                    <!-- Single portfolio -->
                    <div class="mix design html5 col-md-4 col-sm-6 col-xs-12 col-fix">
                        <div class="portfolio-single">
                            <div class="portfolio-head">
                                <img src="http://via.placeholder.com/1500x1000" alt=""/>
                            </div>
                            <div class="portfolio-hover">
                                <h4><span>HTML5</span><a href="#">Project Name Here</a></h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum tincidunt vulputate. </p>
                                <div class="button">
                                    <a data-fancybox="gallery" href="http://via.placeholder.com/1500x1000"><i class="fa fa-search"></i></a>
                                    <a href="portfolio-single.html" class="primary"><i class="fa fa-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ End portfolio -->
                    <!-- Single portfolio -->
                    <div class="mix development col-md-4 col-sm-6 col-xs-12 col-fix">
                        <div class="portfolio-single">
                            <div class="portfolio-head">
                                <img src="http://via.placeholder.com/1500x1000" alt=""/>
                            </div>
                            <div class="portfolio-hover">
                                <h4><span>Web Design</span><a href="#">Project Name</a></h4>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam interdum tincidunt vulputate. </p>
                                <div class="button">
                                    <a data-fancybox="gallery" href="http://via.placeholder.com/1500x1000"><i class="fa fa-search"></i></a>
                                    <a href="portfolio-single.html" class="primary"><i class="fa fa-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ End portfolio -->     
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Button -->
            <div class="button">
                <a href="portfolio-full-width.html" class="btn">More Portfolio<i class="fa fa-angle-double-right"></i></a>
            </div>
            <!-- End Button -->
        </div>
    </div>
</section>
@endsection