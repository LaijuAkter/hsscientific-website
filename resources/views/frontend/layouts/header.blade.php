<style>
    /* banner started */
    .banner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #2387c2;
        color: #fff;
        padding: 2px 1px;
        margin-left: 75px;
        margin-right: 75px;
        font-family: 'Noto Sans Bengali', sans-serif;
    }

    .logo {
        display: flex;
        align-items: center;
    }

    .logo span {
        font-size: 18px;
        font-weight: bold;
        line-height: 1.2;
    }

    .text {
        font-size: 30px;
        font-weight: bold;
        text-align: center;
        flex-grow: 1;
    }

    .button {
        margin-left: auto;
    }

    .button button {
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        background-color: #00b894;
        color: #fff;
        border-radius: 15px;
        cursor: pointer;
        margin-right: 80px;
        border: none;
    }

    .button button:hover {
        background-color: #00a085;
    }

    .banner2 {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #00b894;
        color: #fff;
        padding: 2px 1px;
        margin-left: 75px;
        margin-right: 75px;
        font-family: 'Noto Sans Bengali', sans-serif;
    }

    .logo2 {
        display: flex;
        align-items: center;
    }

    .logo2 span {
        font-size: 18px;
        font-weight: bold;
        line-height: 1.2;
    }

    .text2 {
        font-size: 30px;
        font-weight: bold;
        text-align: center;
        flex-grow: 1;
    }

    .button2 {
        margin-left: auto;
    }

    .button2 button {
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        background-color: #2387c2;
        color: #fff;
        border-radius: 15px;
        cursor: pointer;
        margin-right: 80px;
        border: none;
    }

    .button2 button:hover {
        background-color: #c23616;
    }

    #bannerContainer .banner,
    #bannerContainer .banner2 {
        display: none;
    }

    #bannerContainer .banner.active,
    #bannerContainer .banner2.active {
        display: flex;
    }

    @media (max-width: 992px) {

        .text,
        .text2 {
            font-size: 24px;
            padding: 0 8px;
        }

        .button button,
        .button2 button {
            font-size: 14px;
            padding: 8px 16px;
            margin-right: 15px;
        }

        .banner,
        .banner2 {
            padding: 10px 15px;
        }
    }

    @media (max-width: 600px) {

        .banner,
        .banner2 {
            flex-direction: column;
            align-items: flex-start;
            padding: 12px 15px;
            text-align: left;
        }

        .logo,
        .logo2 {
            margin-bottom: 8px;
        }

        .text,
        .text2 {
            font-size: 20px;
            padding: 0;
            margin-bottom: 8px;
        }

        .button,
        .button2 {
            margin-left: 0;
            width: 100%;
        }

        .button button,
        .button2 button {
            width: 100%;
            font-size: 16px;
            margin-right: 0;
            border-radius: 10px;
        }
    }

    @media (max-width: 375px) {

        .text,
        .text2 {
            font-size: 18px;
        }

        .logo span,
        .logo2 span {
            font-size: 16px;
        }

        .button button,
        .button2 button {
            font-size: 14px;
            padding: 10px;
        }

        .banner,
        .banner2 {
            flex-direction: column;
            align-items: flex-start;
            padding: 5px 5px;
            text-align: center;
        }
    }

    @media (max-width: 768px) {

        .banner,
        .banner2 {
            margin-left: 10px !important;
            margin-right: 10px !important;
        }
    }

    @media (max-width: 480px) {

        .banner,
        .banner2 {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
    }

    /* ----------------------------- */
    /* CATEGORY MOBILE FIX           */
    /* ----------------------------- */

    @media (max-width: 991.98px) {
        .sidebar-categories {
            display: block !important;
            width: 100% !important;
            margin-bottom: 15px !important;
        }
    }


    /* ----------------------------- */
    /* CATEGORY WRAPPER FIX          */
    /* ----------------------------- */

    @media (max-width: 768px) {
        .categories-wrapper {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            width: 100% !important;
        }
    }


    /* ----------------------------- */
    /* SLIDER FULL WIDTH FIX         */
    /* ----------------------------- */

    @media (max-width: 768px) {

        .banner,
        .banner2 {
            margin-left: 10px !important;
            margin-right: 10px !important;
        }
    }

    @media (max-width: 480px) {

        .banner,
        .banner2 {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
    }


    /* ----------------------------- */
    /* ROW FLEX FIX FOR MOBILE       */
    /* ----------------------------- */

    @media (max-width: 991.98px) {
        .categories-and-slider-row {
            flex-direction: column !important;
        }

        .categories-column {
            width: 100% !important;
            order: 1;
        }

        .slider-column {
            width: 100% !important;
            order: 2;
        }
    }


    /* ----------------------------- */
    /* IMAGE RESPONSIVE FIX          */
    /* ----------------------------- */

    .carousel-item img,
    .banner img,
    .banner2 img {
        width: 100% !important;
        height: auto !important;
        object-fit: cover !important;
    }


    /* ----------------------------- */
    /* REMOVE ANY FIXED HEIGHT       */
    /* ----------------------------- */

    @media (max-width: 768px) {
        .carousel-item {
            height: auto !important;
        }
    }

    @media (max-width: 768px) {

        .banner,
        .banner2,
        .categories-wrapper {
            margin-left: 0 !important;
            margin-right: 0 !important;
            width: 100% !important;
        }
    }


    /* banner end */

    .nav-category {
        position: relative;
        width: 100px;
        background-color: #fff;
    }

    .nav-category:hover {
        background-color: #f1f1f1;
    }

    .category-link {
        display: block;
        width: 218px;
        height: 100%;
        padding: 8px 8px;
        color: #2d3436;
        text-decoration: none;
    }

    .category-link:hover {
        text-decoration: none;
        background-color: #f1f1f1;
    }

    .dropdown-submenu {
        display: none;
        position: absolute;
        top: 0;
        left: 100%;
        background-color: #fff;
        border: 1px solid #ddd;
        padding: 10px;
        min-width: 200px;
        z-index: 1000;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        white-space: nowrap;
    }

    .dropdown-submenu a {
        display: block;
        padding: 8px 12px;
        margin-bottom: 5px;
        color: #2d3436;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .dropdown-submenu a:hover {
        background-color: #e9f7ef;
        color: #00b894;
    }

    .nav-category:hover .dropdown-submenu {
        display: block;
    }

    @media (max-width: 991.98px) {
        .sidebar-categories {
            display: block !important;
        }
    }

    /* under banner responsive potion start */
    @media (max-width: 768px) {
        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"] {
            font-size: 12px !important;
            padding: 5px 10px !important;
        }
    }

    @media (max-width: 400px) {
        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"]>div[style*="display: flex"][style*="gap: 30px"][style*="min-width: max-content"] {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 10px !important;
        }

        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"]>div>div[style*="gap: 15px"][style*="font-size:13px"] {
            gap: 8px !important;
            font-size: 11px !important;
        }

        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"]>div>div[style*="gap: 25px"][style*="margin-left:177px"][style*="font-size:13px"] {
            width: 100% !important;
            margin-left: 0 !important;
            gap: 8px !important;
            font-size: 11px !important;
            justify-content: flex-start !important;
        }
    }

    @media (max-width: 375px) {
        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"]>div[style*="display: flex"][style*="gap: 30px"][style*="min-width: max-content"] {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 10px !important;
        }

        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"]>div>div[style*="gap: 15px"][style*="font-size:13px"] {
            gap: 8px !important;
            font-size: 11px !important;
        }

        div[style*="padding: 1px 20px"][style*="white-space: nowrap"][style*="overflow-x: auto"]>div>div[style*="gap: 25px"][style*="margin-left:177px"][style*="font-size:13px"] {
            width: 100% !important;
            margin-left: 0 !important;
            gap: 8px !important;
            font-size: 11px !important;
            justify-content: flex-start !important;
        }
    }

    /* under banner responsive potion end */

    /* for searchbar, logo, heading, add cart portion start*/

    @media (max-width: 768px) {
        .container-fluid[style*="padding: 0 68px"] {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .container-fluid .row.align-items-center {
            height: auto !important;
            padding: 10px 0;
        }

        /* CHANGED col-md-4 → col-md-10 */
        .container-fluid .col-md-10,
        /* CHANGED col-md-8 → col-md-2 */
        .container-fluid .col-md-2 {
            flex: 0 0 100% !important;
            max-width: 100% !important;
            justify-content: center !important;
            margin-bottom: 10px;
        }

        .container-fluid .col-md-10.d-flex.align-items-right {
            justify-content: center !important;
        }

        .container-fluid .col-md-2.d-flex.justify-content-center {
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .container-fluid .col-md-10 a[style*="font-size: 30px"] {
            font-size: 22px !important;
        }

        form.w-100.mt-2 {
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        form.w-100.mt-2 .input-group input.form-control {
            font-size: 14px !important;
        }

        form.w-100.mt-2 .input-group button.btn {
            font-size: 14px !important;
            padding: 8px 12px !important;
        }

        span[style*="position: relative; border:1px solid #2387c2;"] {
            padding: 3px 8px !important;
            gap: 6px !important;
        }

        span[style*="position: relative;"] i.fa-shopping-cart {
            font-size: 18px !important;
        }

        span[style*="position: relative;"] .badge {
            font-size: 14px !important;
        }

        @media (max-width: 576px) {
            .container-fluid .col-md-2.d-flex.justify-content-center {
                flex-wrap: wrap !important;
                justify-content: center !important;
                gap: 10px;
            }

            .container-fluid .col-md-2.d-flex.justify-content-center>a.ticket,
            .container-fluid .col-md-2.d-flex.justify-content-center>a:not(.ticket) {
                font-size: 13px !important;
                color: #2d3436 !important;
                text-decoration: none !important;
                white-space: nowrap;
            }
        }
    }

    @media (max-width: 375px) {
        .container-fluid .col-md-10 a[style*="font-size: 30px"] {
            font-size: 18px !important;
        }

        form.w-100.mt-2 .input-group input.form-control {
            font-size: 13px !important;
            padding: 5px 8px !important;
            height: 36px !important;
        }

        form.w-100.mt-2 .input-group button.btn {
            font-size: 13px !important;
            padding: 6px 12px !important;
            height: 36px !important;
        }

        span[style*="position: relative;"] i.fa-shopping-cart {
            font-size: 16px !important;
        }

        .container-fluid .col-md-2.d-flex.justify-content-center>a.ticket,
        .container-fluid .col-md-2.d-flex.justify-content-center>a:not(.ticket) {
            font-size: 11px !important;
        }
    }


    /* for navbar beside the categories */
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');

    .nav-container {
        position: relative;
    }

    .hamburger {
        display: none;
        font-size: 26px;
        cursor: pointer;
        padding: 10px 20px;
        color: #2d3436;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding-left: 20px;
        transition: max-height 0.3s ease;
        flex-wrap: wrap;
    }

    .nav-link a {
        text-decoration: none;
        color: #2d3436;
        margin-top: 7px;
        margin-right: 25px;
        font-size: 17px;
        letter-spacing: 1px;
        font-family: 'Bebas Neue', sans-serif;
        text-transform: uppercase;
    }

    .nav-link a:hover {
        color: #2387c2;
    }

    @media (max-width: 991.98px) {
        .hamburger {
            display: block;
            font-size: 24px;
            cursor: pointer;
        }

        .nav-container {
            position: relative;
        }

        .nav-link {
            display: none;
            flex-direction: column;
            background-color: #fff;
            position: absolute;
            top: 60px;
            left: -30px;
            width: calc(100% + 50px);
            box-sizing: border-box;
            z-index: 999;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-link.show {
            display: flex;
        }

        .nav-link a {
            margin: 10px 0;
            font-size: 16px;
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
        }
    }

    .categories-wrapper {
        margin-left: 74px;
    }

    @media (max-width: 768px) {
        .categories-wrapper {
            margin-left: 0 !important;
            width: 100% !important;
        }
    }


    .categories-bar {
        background-color: #2387c2;
        color: white;
        padding: 08px 04px;
        display: flex;
        align-items: center;
        letter-spacing: 2px;
        font-family: 'Bebas Neue', sans-serif;
        text-transform: uppercase;
        cursor: pointer;
        position: relative;
        z-index: 2;
    }

    element.style {
        box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
        background-color: #e8f6f3;
        display: flex;
        align-items: center;
        height: 41px;
    }

    .categories-bar i {
        margin-right: 10px;
    }

    .custom-category-nav {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #fff;
        border: 1px solid #ddd;
        z-index: 1;
        padding: 10px;
        width: 220px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        flex-direction: column;
    }

    .categories-wrapper:hover .custom-category-nav {
        display: flex;
    }

    .custom-nav-category {
        position: relative;
        width: 100%;
        background-color: #fff;
    }

    .custom-nav-category:hover {
        background-color: #f1f1f1;
    }

    .custom-category-link {
        display: block;
        width: 100%;
        padding: 8px;
        color: #2d3436;
        text-decoration: none;
    }

    .custom-category-link:hover {
        background-color: #f1f1f1;
        color: #2387c2;
    }

    .custom-arrow {
        margin-left: auto;
        font-size: 20px;
    }

    .custom-dropdown-submenu {
        display: none;
        position: absolute;
        top: 0;
        left: 100%;
        background-color: #fff;
        border: 1px solid #ddd;
        padding: 10px;
        min-width: 200px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        white-space: nowrap;
    }

    .custom-dropdown-submenu a {
        display: block;
        padding: 8px 12px;
        color: #2d3436;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .custom-dropdown-submenu a:hover {
        color: #2387c2;
        background-color: #f9f3f3;
    }

    .custom-nav-category:hover .custom-dropdown-submenu {
        display: block;
    }


    header {
    position: static; /* normal scrolling */
    width: 100%;
}


body {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

</style>

{{-- for banner --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const banners = [
            document.querySelector('.banner'),
            document.querySelector('.banner2')
        ];
        let currentIndex = 0;

        function showBanner(index) {
            banners.forEach((banner, i) => {
                if (i === index) {
                    banner.classList.add('active');
                } else {
                    banner.classList.remove('active');
                }
            });
        }
        showBanner(currentIndex);
        setInterval(() => {
            currentIndex = (currentIndex + 1) % banners.length;
            showBanner(currentIndex);
        }, 4000);
    });
</script>

<header style="background-color: #fff; color: #2d3436; font-family: Arial, sans-serif;">
    {{-- topbar started --}}
    <div
        style="padding: 1px 20px; font-size: 14px; background-color:#2387c2; color:#fff; white-space: nowrap; overflow-x: auto;">

        @php
            $aboutPages = App\Models\Page::where('id', 16)->get();
            $blogPages = App\Models\Page::where('id', 28)->get();
        @endphp

        <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">

            <!-- Left Section -->
            <div style="display: flex; align-items: center; gap: 20px; font-size:13px;">

                <span style="display:flex; align-items:center; gap:6px;">
                    <i class="fas fa-phone" style="color:#fff;"></i> +88-01911-580686
                </span>



                <span style="display:flex; align-items:center; gap:6px;">
                    <img src="{{ asset('/public/frontend/img/mail.png') }}" style="height:14px;" alt="mail">
                    <a href="mailto:ajalil788@gmail.com" style="color:#fff; text-decoration:none;">
                        ajalil788@gmail.com
                    </a>
                </span>
                {{-- <span style="display:flex; align-items:center; gap:6px;">
                <i class="fas fa-phone" style="color:#fff;"></i> +880 1722-623101
            </span> --}}
            </div>

            <!-- Right Section -->
            <div style="display: flex; align-items: center; gap: 25px; font-size:13px;">

                @foreach ($blogPages as $page)
                    <a href="{{ url('page/' . $page->slug) }}" style="color:#fff; text-decoration:none;">
                        {{ $page->page_name }}
                    </a>
                @endforeach

                <a href="{{ route('shop', $allCategories->first()->slug ?? '') }}"
                    style="color:#fff; text-decoration:none;">
                    Shop
                </a>

                @foreach ($aboutPages as $page)
                    <a href="{{ url('page/' . $page->slug) }}" style="color:#fff; text-decoration:none;">
                        {{ $page->page_name }}
                    </a>
                @endforeach

                @guest('customerGuard')
                    <a href="{{ route('sign.in') }}"
                        style="color:#fff; text-decoration:none; font-size:13px; border:1px solid #fff;
                    background-color:transparent; padding:3px 10px;">
                        My Account
                    </a>
                @endguest
            </div>

        </div>
    </div>



    <div
        style="box-shadow: 0 5px 5px rgba(0,0,0,0.1); background-color: #2387c2; padding: 1px 0; display: flex; justify-content: center; align-items: center;">
    </div>
    {{-- topbar ended --}}

    <!-- Header Bar -->
    <!-- Updated header -->
    <div class="container-fluid" style="background-color: #ffffff; padding: 0 68px;">
        <div class="row align-items-center" style="height: 80px;">

            <!-- LEFT (Logo centered using mx-auto) -->
            <div class="col-md-10 d-flex justify-content-center">
                <div class="brand d-flex align-items-start" style="gap:12px;">
                    <img src="{{ asset('public/frontend/img/logo1.jpg') }}" alt="Logo" style="max-height:50px;">
                    <div class="brand-text">
                        <a href="{{ route('home') }}" class="brand-link" style="text-decoration:none; color: #2387c2;">
                            <h1 class="brand-name" style="color:red; font-weight:700; margin:0; line-height:1.1;">
                                H. S. Scientific &amp; Chemical Co.
                            </h1>
                        </a>
                        <p class="brand-sub"
                            style="font-size:12px; margin:4px 0 0; color:#555; max-width:420px; line-height:1.25;">
                            Importer, Wholeseller, Dealer &amp; Order Supplier of Scientific, Medical, Surgical,
                            Hospital,
                            Stationary Goods, Laboratory Equipments, Glasswares and Reagent Chemicals.
                        </p>
                    </div>
                </div>
            </div>

            <!-- RIGHT (Cart + Auth) -->
            <div class="col-md-2 d-flex justify-content-end align-items-center">

                <span
                    style="position: relative; background-color:#2387c2; padding:3px 5px; display:inline-flex; align-items:center; gap:10px;">
                    <div class="d-flex align-items-center" style="margin-left:10px;">
                        <a href="{{ route('cart.page') }}"
                            style="font-size:14px; text-decoration:none; color:white; display:flex; align-items:center;">
                            <i class="fa fa-shopping-cart" style="font-size:20px;"></i>
                        </a>
                        <span class="badge rounded-pill" style="font-size:18px;">
                            {{ count(session('cart', [])) }}
                        </span>
                    </div>
                </span>

                @auth('customerGuard')
                    <div class="d-flex align-items-center gap-3 ms-3">
                        <a href="{{ route('customer.dashboard') }}"
                            style="color:#2d3436; font-size:16px; font-weight:500; text-decoration:none;">
                            👤 {{ auth('customerGuard')->user()->name }}
                        </a>

                        <a href="{{ route('sign.out') }}"
                            style="background-color:#2387c2; color:#fff; font-size:14px; font-weight:500; text-decoration:none; padding:5px 12px; border-radius:6px; transition:all 0.2s ease-in-out;"
                            onmouseover="this.style.backgroundColor='#b71c1c';"
                            onmouseout="this.style.backgroundColor='#2387c2';">
                            Logout
                        </a>
                    </div>
                @endauth

            </div>

        </div>
    </div>



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .top-bar {
            display: flex;
            align-items: center;
            position: relative;
        }

        /* Desktop Search Bar (default) */
        .searchbar-wrapper {
            position: absolute;
            left: 40%;
            transform: translateX(-50%);
            width: 350px;
            display: block;
        }

        /* Mobile search bar hidden by default (desktop mode) */
        .mobile-searchbar-wrapper {
            display: none;
            padding: 8px 10px;
            background: #e8f6f3;
        }

        /* Shared styling */
        .search-group {
            display: flex;
            align-items: center;
        }

        .search-input {
            border: 1px solid #2387c2;
            border-radius: 20px 0 0 20px;
            height: 26px;
            font-size: 12px;
            padding: 2px 8px;
        }

        .search-btn {
            background: #2387c2;
            color: white;
            border-radius: 0 20px 20px 0;
            height: 26px;
            padding: 0 10px;
            font-size: 12px;
        }

       /* ============================================================
   FULL MOBILE VIEW FIXED CODE
   ============================================================ */
@media (max-width: 767px) {

    /* Hide desktop search bar */
    .searchbar-wrapper {
        display: none !important;
    }

    /* Show mobile search bar */
    .mobile-searchbar-wrapper {
        display: block !important;
        padding: 6px 8px !important;
        background: #e8f6f3;
    }

    .mobile-searchbar-wrapper .search-group {
        gap: 5px;
        width: 100%;
    }

    .mobile-searchbar-wrapper .search-input {
        width: 100% !important;
        flex: 1;
    }

    /* Category button smaller */
    .categories-wrapper #categoryToggle {
        padding: 0 10px !important;
        font-size: 12px !important;
        height: 32px !important;
        display: flex;
        align-items: center;
        border-radius: 4px;
    }

    /* CATEGORY DROPDOWN FIXED ABOVE SLIDER */
    .custom-category-nav {
        z-index: 99999 !important;
        position: absolute !important;
        top: 38px !important;
        width: 200px !important;
    }

    .custom-dropdown-submenu {
        z-index: 99999 !important;
    }

    /* NAV LINKS (MOBILE) FIXED */
    #navLinks {
        display: none;
    }

#navLinks.show {
    display: block !important;
    background: white;
    padding: 1px 12px;
    position: absolute;
    top: 40px;
    right: 0;
    z-index: 99999;
    /* width: 220px !important; */
    transform: translateX(-20%);   /* <-- shifts menu left */
    box-shadow: 0 3px 6px rgba(0,0,0,0.2);
    border-radius: 4px;
}


    #navLinks.show a {
        display: block;
        padding: 1px 0;
        font-size: 12px;
        color: #333;
        white-space: nowrap !important;   /* ✔ no breaking */
    }

    /* Prevent slider from covering menus */
    .top-bar {
        position: relative;
        z-index: 99999 !important;
    }
    
}


/* ============================================================
   TAB VIEW (768px – 991px)
   ============================================================ */
        @media (min-width: 768px) and (max-width: 991px) {

            /* TOP BAR ALIGNMENT */
            .top-bar {
                justify-content: space-between !important;
                padding: 0 15px !important;
                gap: 15px !important;
                position: relative;
                z-index: 99999;
                /* prevents slider overlap */
            }

            /* CATEGORY BUTTON (TAB SIZE) */
            .categories-wrapper #categoryToggle {
                padding: 0 14px !important;
                font-size: 14px !important;
                height: 34px !important;
                border-radius: 4px;
                min-width: 130px !important;
                display: flex;
                align-items: center;

            }

            /* CATEGORY DROPDOWN FIX */
            .custom-category-nav {
                position: absolute !important;
                left: 0 !important;
                top: 38px !important;
                width: 230px !important;
                z-index: 99999 !important;
            }

            .custom-dropdown-submenu {
                z-index: 99999 !important;
                left: 230px !important;
            }

            /* SEARCHBAR APPEARS LIKE A TABLET INPUT */
            .mobile-searchbar-wrapper {
                display: block !important;
                width: 55% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .mobile-searchbar-wrapper .search-group {
                width: 100% !important;
            }

            .mobile-searchbar-wrapper .search-input {
                width: 100% !important;
                flex: 1 !important;
                font-size: 13px;
                height: 30px;
            }

            /* HIDE DESKTOP SEARCH BAR */
            .searchbar-wrapper {
                display: none !important;
            }

            #navLinks a {
                padding: 4px 0;
                font-size: 14px !important;
                color: #333;
            }

            /* HAMBURGER MENU FIX FOR TAB */
            .hamburger {
                font-size: 20px !important;
                padding: 0 12px !important;
                display: block !important;
            }


            #navLinks {
                display: none !important;
                /* keep hidden by default */
                flex-wrap: wrap !important;
                gap: 12px !important;
                white-space: normal !important;
                text-align: left !important;
                line-height: 20px;
                font-size: 14px !important;
            }

            #navLinks.show {
                display: block !important;
                background: white;
                padding: 12px;
                position: absolute;
                top: 42px;
                right: 0;
                width: 150px !important;
                transform: translateX(-20%);
                border-radius: 6px;
                z-index: 99999;
                box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
            }

            #navLinks.show a {
                display: block !important;
                white-space: nowrap !important;
            }
        }
    </style>

    <div 
        style="box-shadow: 0 4px 4px rgba(0,0,0,0.1); background-color: #e8f6f3; display: flex; align-items: center; height: 40px;">
        <div class="top-bar" style="position: relative; width: 100%; display: flex; align-items: center;">
            <!-- desktop Search Bar -->
            <div class="searchbar-wrapper">
                <form action="{{ route('search') }}" method="GET">
                    <div class="input-group search-group">
                        <input type="text" name="keyword" class="form-control search-input"
                            placeholder="Search Your Products...">
                        <button type="submit" class="btn search-btn">Search</button>
                    </div>
                </form>
            </div>

            <!-- ⭐ CENTER SEARCH END -->


            <!-- Category Toggle -->
            <div class="categories-wrapper" style="position: relative;">
                <!-- Mobile Search Bar -->


                <div class="categories-bar" id="categoryToggle"
                    style="padding: 0 15px; font-size: 14px; cursor: pointer; display: flex; align-items: center;">
                    <i class="bi bi-list" style="font-size: 16px;"></i>
                    <span style="margin-left: 6px;">CATEGORIES</span>
                    <i class="bi bi-caret-down-fill ms-2" style="font-size: 12px; margin-left: 8px;"></i>
                </div>

                <!-- Dropdown -->
                <nav class="custom-category-nav"
                    style="position: absolute; top: 40px; left: 0; background: #fff; box-shadow: 0 3px 6px rgba(0,0,0,0.1); border-radius: 4px; padding: 8px 0; width: 200px; display: none; opacity: 0; transition: opacity 0.3s ease;">
                    @foreach ($allCategories->take(14) as $categoryItem)
                        <div class="custom-nav-category" style="padding: 5px 12px; position: relative;">
                            <a href="{{ route('shop', $categoryItem->slug) }}"
                                class="category-link d-flex justify-content-between align-items-center"
                                style="text-decoration: none; color: #2d3436; font-size: 13px;">
                                {{ $categoryItem->name }}
                                @if ($categoryItem->subcategories->count())
                                    <span style="font-size:12px;"></span>
                                @endif
                            </a>

                            @if ($categoryItem->subcategories->count())
                                <div class="custom-dropdown-submenu"
                                    style="display:none; position:absolute; left:200px; top:0; background:#fff; border:1px solid #ccc; padding:6px 0; border-radius:4px; box-shadow:0 3px 6px rgba(0,0,0,0.1);">
                                    @foreach ($categoryItem->subcategories as $sub)
                                        <a href="{{ url('subcategory/' . $sub->slug) }}"
                                            style="display:block; padding:5px 10px; color:#2d3436; text-decoration:none; font-size:12px;">
                                            {{ $sub->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </nav>
            </div>
       
            <!-- Navigation Links -->
            <div class="nav-container" style="margin-left: auto; display: flex; align-items: center;">
                <div class="hamburger" onclick="toggleMenu()" style="cursor: pointer; padding: 0 10px;">
                    <i class="bi bi-list"></i>
                </div>

                <div class="nav-link" id="navLinks" style=" gap: 10px; font-size: 13px;">
                    <a href="{{ route('home') }}">HOME</a>
                    <a href="{{ route('allcategories') }}">ALL CATEGORIES</a>
                    <a href="{{ route('sign.in') }}">HOW TO ORDER</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('contact.us') }}">CONTACT US</a>
                </div>
            </div>

        </div>
    </div>

    <!-- Scripts -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.getElementById("categoryToggle");
    const dropdown = document.querySelector(".custom-category-nav");
    const navLinks = document.getElementById("navLinks");
    const hamburger = document.querySelector(".hamburger");

    let catOpen = false;

    // ----------------------------
    // CATEGORY DROPDOWN CLICK (mobile + tab)
    // ----------------------------
    toggle.addEventListener("click", function () {
        if (window.innerWidth < 992) {  // only mobile/tablet
            catOpen = !catOpen;
            if (catOpen) {
                dropdown.style.display = "block";
                setTimeout(() => dropdown.style.opacity = "1", 10);
            } else {
                dropdown.style.opacity = "0";
                setTimeout(() => dropdown.style.display = "none", 200);
            }
        }
    });

    // ----------------------------
    // SUBMENU HOVER (desktop + tab)
    // ----------------------------
    document.querySelectorAll(".custom-nav-category").forEach(item => {
        const submenu = item.querySelector(".custom-dropdown-submenu");
        if (submenu) {
            item.addEventListener("mouseenter", () => submenu.style.display = "block");
            item.addEventListener("mouseleave", () => submenu.style.display = "none");
        }
    });

    // ----------------------------
    // DESKTOP CATEGORY HOVER
    // ----------------------------
    function attachDesktopHover() {
        if (window.innerWidth >= 992) {
            // Hover on toggle
            toggle.addEventListener("mouseenter", showDropdown);
            toggle.addEventListener("mouseleave", hideDropdown);

            // Hover on dropdown
            dropdown.addEventListener("mouseenter", showDropdown);
            dropdown.addEventListener("mouseleave", hideDropdown);
        }
    }

    function showDropdown() {
        dropdown.style.display = "block";
        setTimeout(() => dropdown.style.opacity = "1", 10);
    }

    function hideDropdown() {
        dropdown.style.opacity = "0";
        setTimeout(() => dropdown.style.display = "none", 200);
    }

    attachDesktopHover();

    // ----------------------------
    // HAMBURGER MENU (mobile + tab)
    // ----------------------------
    navLinks.classList.remove("show"); // hide menu on load

    hamburger.addEventListener("click", function () {
        navLinks.classList.toggle("show");
    });

    // ----------------------------
    // WINDOW RESIZE
    // ----------------------------
    window.addEventListener("resize", () => {
        // reset category dropdown
        if (window.innerWidth >= 992) {
            dropdown.style.display = "none";
            dropdown.style.opacity = "0";
        } else {
            catOpen = false;
            dropdown.style.display = "none";
            dropdown.style.opacity = "0";
        }
    });

});
</script>



</header>
<!-- Header Section End -->
