<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Ashion Template">
    <meta name="keywords" content="Ashion, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="google-site-verification" content="y1v-uF9XB_oiHb-quN9ZbiSG9Qkqwujnh6tsUL0zjEc" />

    <title>H. S. Scientific & Chemical Co.</title>
    <link rel="icon" href="{{ asset('public/frontend/img/logo1.jpg') }}" type="image/x-icon">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/jquery-ui.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/magnific-popup.css') }}" type="text/css">
    {{-- <link rel="stylesheet" href="{{ asset('/public/frontend/css/owl.carousel.min.css') }}" type="text/css"> --}}
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('/public/frontend/css/style.css') }}" type="text/css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</head>


<style>
    .whatsapp-float {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
    }

    /* WhatsApp circular button */
    .whatsapp-button {
        background-color: #25D366;
        color: white;
        font-size: 26px;
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }

    /* Popup box */
    .whatsapp-popup {
        position: absolute;
        bottom: 70px;
        right: 0;
        width: 280px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        display: none;
        padding: 15px;
    }

    /* Sub styles inside popup */
    .whatsapp-popup .header {
        background: #25D366;
        color: white;
        padding: 8px;
        border-radius: 5px 5px 0 0;
        font-weight: bold;
        font-size: 14px;
        text-align: center;
    }

    .whatsapp-popup .subtext {
        font-size: 13px;
        color: #333;
        margin: 10px 0;
    }

    .whatsapp-popup .contact-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #eee;
        border-radius: 6px;
        padding: 10px;
        background: #f9f9f9;
    }

    .contact-box .left i {
        font-size: 30px;
        color: #25D366;
    }

    .contact-box .right {
        flex-grow: 1;
        padding: 0 10px;
    }

    .contact-box .right strong {
        font-size: 14px;
    }

    .contact-box .open-icon {
        font-size: 22px;
        color: #25D366;
    }
</style>


<body>
    



    @include('frontend.layouts.header')


    @yield('content')


    @include('frontend.layouts.footer')


    <!-- Search Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search End -->

    <!-- Js Plugins -->
    <script src="{{ asset('/public/frontend/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/mixitup.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/jquery.slicknav.js') }}"></script>
    {{-- <script src="{{ asset('/public/frontend/js/owl.carousel.min.js') }}"></script> --}}
    <script src="{{ asset('/public/frontend/js/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('/public/frontend/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if (Session::has('success'))
        <script>
            swal({
                title: "Success",
                text: "{{ Session::get('success') }}",
                icon: "success",
                button: "OK"
            });
        </script>
    @endif
    @if (Session::has('error'))
        <script>
            swal({
                title: "Error",
                text: "{{ Session::get('error') }}",
                icon: "error",
                button: "OK"
            });
        </script>
    @endif
    @if (Session::has('warning'))
        <script>
            swal({
                title: "Warning",
                text: "{{ Session::get('warning') }}",
                icon: "warning",
                button: "OK"
            });
        </script>
    @endif


    <!-- WhatsApp Floating Button -->
    <!-- WhatsApp Support Widget -->
    <div class="whatsapp-float">
        <div class="whatsapp-button" id="whatsapp-button">
            <i class="fab fa-whatsapp"></i>
        </div>

        <!-- Popup Box -->
        <div class="whatsapp-popup" id="whatsapp-popup">
            <div class="header">Start a Conversation</div>
            <div class="subtext">Hi! Click one of our members below to chat on WhatsApp</div>
            <div class="contact-box">
                <div class="left">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <a href="https://wa.me/01722623101" target="_blank" style="text-decoration: none; color: inherit;">
                    <div class="right">
                        <strong>Welcome to H. S. Scientific & Chemical Co.!</strong>
                        <p>How Can I Assist You?</p>
                    </div>
                </a>

                <!-- WhatsApp icon separately -->
                <a href="https://wa.me/01722623101" target="_blank">
                    <i class="fab fa-whatsapp open-icon"></i>
                </a>

            </div>
        </div>
    </div>

    <script>
        const btn = document.getElementById('whatsapp-button');
        const popup = document.getElementById('whatsapp-popup');

        btn.addEventListener('click', function() {
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        });

        // Optional: click outside to close
        document.addEventListener('click', function(e) {
            if (!btn.contains(e.target) && !popup.contains(e.target)) {
                popup.style.display = 'none';
            }
        });
    </script>

@flasher_render
</body>

</html>
