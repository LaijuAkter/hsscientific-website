@extends('frontend.master')
@section('content')

<style>
   
</style>

<div class="breadcrumb-area">
    <div class="container">
        <h1>Contact Us</h1>
        <a href="{{ route('home') }}">Home</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <a href="#">Contact Us</a>
    </div>
</div>

<!-- Contact Section Begin -->
<section class="contact spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="contact__content">
                    <div class="contact__address">
                        <h5>Contact info</h5>
                        <h3>H. S. Scientific & Chemical Co.</h3>
                        <ul>
                            <li>
                                <h6><i class="fa fa-map-marker"></i>Address</h6>
                                <p>27, Russell Center (Ground floor), Hatkhola Road, Tikatuli<br>
                                    Dhaka-1203, Bangladesh.</p>
                            </li>
                            <li>
                                <h6><i class="fa fa-phone"></i>Phone</h6>
                                <p>
                                    <span>+88-01911-580686</span><br>
                                    <span>+88-01722-623101</span>
                                </p>
                            </li>
                            <li>
                                <h6><i class="fa fa-headphones"></i>Support</h6>
                                <p>ajalil788@gmail.com</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-6">
                <div class="contact__form">
                    <h5>SEND MESSAGE</h5>
                    <form action="{{ route('contact.us.query') }}" method="POST">
                        @csrf
                        <input type="text" placeholder="Name" name="name" required>
                        <input type="email" placeholder="Email" name="email" required>
                        <input type="tel" placeholder="Phone" name="phone" required>
                        <textarea placeholder="Message" name="message" required></textarea>
                        <button type="submit" class="site-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Section End -->

<!-- Map Embed -->
<div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d82641.09699796373!2d90.33816310018565!3d23.738284237075714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b911509ce169%3A0x8cdbb4975b82dc8e!2sH%20s%20scientific%20and%20chemical%20co!5e0!3m2!1sen!2sbd!4v1764589452185!5m2!1sen!2sbd"
            width="100%" 
            height="350" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

@endsection