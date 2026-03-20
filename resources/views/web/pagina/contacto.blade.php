@section('titulo', 'Contacto')
@extends('principal')
@section('contenido')
<section id="call-action" class="section wow fadeInUp">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="call-action-main">
                    <h2>I'm Ready for your next project</h2>
                    <p>Nam eleifend, turpis ac laoreet tincidunt, arcu purus ultricies nisl, quis molestie nibh lacus et dui. Nunc efficitur turpis lorem, bibendum dictum libero ornare a. Proin quis metus massa. Aliquam erat volutpat. Nullam eu convallis arcu, sit amet pulvinar odio. Nulla facilisi. Nullam ac nibh ac lectus aliquet aliquam. Interdum et malesuada fames ac ante ipsum primis in faucibus. Etiam sed ipsum non tortor posuere rutrum. </p>
                    <div class="button">
                        <a href="#" class="btn"><i class="fa fa-address-book"></i>Hire ME Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
        
<section id="contact" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="section-title">
                    <h1><span>Contact</span> Me<i class="fa fa-star"></i></h1>
                    <p>ontrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old<p>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Contact Form -->
            <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInLeft" data-wow-delay="0.4s">
                <form class="form" method="post" action="mail/mail.php">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" name="name" placeholder="Full Name" required="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Your Email" required="required">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea name="message" rows="6" placeholder="Type Your Message Here" ></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group button"> 
                                <button type="submit" class="button primary"><i class="fa fa-send"></i>Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!--/ End Contact Form -->
            <!-- Contact Address -->
            <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInRight" data-wow-delay="0.8s">
                <div class="contact">
                    <!-- Single Address -->
                    <div class="single-address">
                        <i class="fa fa-phone"></i> 
                        <div class="title">
                            <h4>My Phone</h4>
                            <p>+1-202-555-0100,<br>+441632960431</p>
                        </div>
                    </div>
                    <!--/ End Single Address -->
                    <!-- Single Address -->
                    <div class="single-address">
                        <i class="fa fa-envelope"></i> 
                        <div class="title">
                            <h4>Email Address</h4>
                            <p>contact@muntasir.com,<br>info@muntasir.com</p>
                        </div>
                    </div>
                    <!--/ End Single Address -->
                    <!-- Single Address -->
                    <div class="single-address">
                        <i class="fa fa-map"></i> 
                        <div class="title">
                            <h4>My Location</h4>
                            <p>24/8 Dokkhin Khan, <br>Uttara Dhaka Bangladesh</p>
                        </div>
                    </div>
                    <!--/ End Single Address -->
                </div>
            </div>
            <!--/ End Contact Address -->
        </div>
    </div>
</section>


<div id="clients" class="section" data-stellar-background-ratio="0.3">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="clients-slider">
                    <!-- Single Clients -->
                    <div class="single-clients">
                        <a href="#" target="_blank"><img src="asset/images/clients-1.png" alt="#"></a>
                    </div>
                    <!--/ End Single Clients -->
                    <!-- Single Clients -->
                    <div class="single-clients active">
                        <a href="#" target="_blank"><img src="asset/images/clients-2.png" alt="#"></a>
                    </div>
                    <!--/ End Single Clients -->
                    <!-- Single Clients -->
                    <div class="single-clients">
                        <a href="#" target="_blank"><img src="asset/images/clients-3.png" alt="#"></a>
                    </div>
                    <!--/ End Single Clients -->
                    <!-- Single Clients -->
                    <div class="single-clients">
                        <a href="#" target="_blank"><img src="asset/images/clients-4.png" alt="#"></a>
                    </div>
                    <!--/ End Single Clients -->
                    <!-- Single Clients -->
                    <div class="single-clients">
                        <a href="#" target="_blank"><img src="asset/images/clients-5.png" alt="#"></a>
                    </div>
                    <!--/ End Single Clients -->
                    <!-- Single Clients -->
                    <div class="single-clients">
                        <a href="#" target="_blank"><img src="asset/images/clients-6.png" alt="#"></a>
                    </div>
                    <!--/ End Single Clients -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection