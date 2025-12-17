<!-- Footer Section Begin -->
<footer class="footer" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d3436 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-7">
                <div class="footer__about">
                    <div class="footer__logo mb-3">
                        <a href="{{ route('home') }}"
                            style="color: #10e02c; font-size: 20px; text-decoration: none; font-weight: bold; 
                                   text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                            H. S. Scientific & Chemical Co.
                        </a>
                    </div>

                    <div style="font-family: Arial, sans-serif; color: #ffffff; line-height: 1.6; font-size: 14px;">
                        <div>
                            <p style="margin: 0 0 8px 0; color:#ffffff; font-size: 13px;">
                                <strong style="color: #ffffff;">Address:</strong>
                                27, Russell Center, Hatkhola Road,<br> Tikatuli, Dhaka-1203
                            </p>

                            <p style="margin: 0 0 5px 0; color:#ffffff; font-size: 13px;">
                                <strong style="color: #ffffff;">Email:</strong>
                                <a href="mailto:rbstar1986@gmail.com"
                                    style="color: #ffffff; text-decoration: none; transition: color 0.3s ease; font-size: 13px;">
                                    ajalil788@gmail.com
                                </a>
                            </p>

                            <p style="margin: 0; color:#ffffff; font-size: 13px;">
                                <strong style="color: #ffffff;">Phone:</strong>
                                <a href="tel:+8801784600029"
                                    style="color: #ffffff; text-decoration: none; transition: color 0.3s ease; font-size: 13px;">
                                    +88-01911-580686 ,+88-01722-623101
                                
                                </a> <br>
                                <br><a href="https://www.facebook.com/profile.php?id=61583713512617"
                            style="background: #ffffff; color: rgb(27, 184, 247); width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 8px; text-decoration: none; transition: all 0.3s ease;"
                            onmouseover="this.style.background='#4b7faa'; this.style.transform='scale(1.1)';"
                            onmouseout="this.style.background='#4b7faa'; this.style.transform='scale(1)';">
                            <i class="fa-brands fa-facebook-f" style="font-size: 14px;"></i>
                        </a>
                        <a href="#"
                            style="background: #ffffff; color: rgb(24, 17, 121);; width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 8px; text-decoration: none; transition: all 0.3s ease;"
                            onmouseover="this.style.background='#4b7faa'; this.style.transform='scale(1.1)';"
                            onmouseout="this.style.background='#4b7faa'; this.style.transform='scale(1)';">
                            <i class="fa-brands fa-twitter" style="font-size: 14px;"></i>
                        </a>
                        <a href="#"
                            style="background: #ffffff; color: rgb(238, 12, 23);; width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 8px; text-decoration: none; transition: all 0.3s ease;"
                            onmouseover="this.style.background='#4b7faa'; this.style.transform='scale(1.1)';"
                            onmouseout="this.style.background='#4b7faa'; this.style.transform='scale(1)';">
                            <i class="fa-brands fa-youtube" style="font-size: 14px;"></i>
                        </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-3 col-sm-6 mx-auto">
                <div class="footer__widget">
                    <h6
                        style="
   color: #ffffff;
    font-size: 16px;
    margin: 0 0 15px 0;
    border-bottom: 2px solid #f7f7f7;
    padding-bottom: 3px;   /* gap between text and border */
    line-height: 1.2;      /* adjust for vertical spacing */
    display: inline-block;
    width: fit-content;
">
                        Quick Links
                    </h6>

                    <ul style="list-style: none; padding: 0; margin: 0;">

                        @php
                            $pageList = App\Models\Page::all();
                        @endphp

                        @foreach ($pageList->take(6) as $page)
                            <li style="margin-bottom: 8px;">
                                <a class="d-flex align-items-center"
                                    href="{{ route('frontend.pages.page', $page->slug) }}"
                                    style="color: #ffffff; text-decoration: none; transition: all 0.3s ease; padding: 5px 8px; border-radius: 4px; font-size: 13px;"
                                    onmouseover="this.style.color='#2387c2'; this.style.backgroundColor='rgba(214, 48, 49, 0.1)';"
                                    onmouseout="this.style.color='#ffffff'; this.style.backgroundColor='transparent';">
                                    <i class="bi bi-arrow-right-circle me-2"
                                        style="color: #ffffff; font-size: 12px;"></i>
                                    {{ $page->page_name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

          

        <div class="col-lg-4 col-md-3 col-sm-4">
    <div class="footer__widget">

        <!-- Location Title -->
        <h6 class="text-white">
            We Are Here
        </h6>

        <div style="width:100%; border-radius:6px; overflow:hidden; margin-bottom:20px;">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5165.777493838703!2d90.41482934265218!3d23.720395368733328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b85231ba4db5%3A0x529b7b7c06ddcf6b!2sRussell%20Center%20~%20TikaTuly!5e0!3m2!1sen!2sbd!4v1763891407931!5m2!1sen!2sbd" width="300" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
         

    </div>
</div>


        <div class="row">
            <div class="col-lg-12">
                <div class="container-fluid text-center"
                    style="border-top: 2px solid #ffffff; padding: 1rem; margin-top: 1rem;">
                    <p class="m-0 text-white" style="font-size: 14px;">
                        &copy; <span>H. S. Scientific & Chemical Co.</span>
                        All Rights Reserved.
                    </p>
                    <div class="mt-2">
                        <iframe frameborder="0"
                            src="https://www.bdtradeinfo.com/atyp/poweredby08.html?&linkTarget=_blank" width="100%"
                            height="25px" scrolling="no"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer Section End -->

<style>
    /* Footer row fix: equal height & vertical alignment */
    .footer .row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        /* column top aligned */
        justify-content: space-between;
        /* space adjust between columns */
    }

    /* Middle column (Quick Links) center fix */
    .footer .footer__widget {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        height: 100%;
    }

    .footer {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d3436 100%) !important;
        padding: 30px 0 0 0;
        position: relative;
        overflow: hidden;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #d63031 0%, #00b894 50%, #d63031 100%);
    }

    .footer__widget h6 {
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .footer__social a {
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
    }

    .payment-method {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .payment-method:hover {
        box-shadow: 0 4px 8px rgba(0, 184, 148, 0.3);
    }

    @media (max-width: 768px) {
        .footer {
            padding: 20px 0 0 0;
        }

        .footer__logo a {
            font-size: 20px !important;
        }

        .footer__widget h6 {
            font-size: 16px !important;
        }

        .footer__social a {
            width: 30px !important;
            height: 30px !important;
        }
    }
</style>
