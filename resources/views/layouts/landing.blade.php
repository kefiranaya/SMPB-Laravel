<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="kanonik" href="" >
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>
        @yield('title') - {{ config('app.name') }}
    </title>

    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo_baru.png') }}?v=3">

    @include('includes.head')
    @include('includes.css')
    <style>
        html, body {
            font-family: 'Poppins' !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .main-wrapper .page-wrapper {
            width: 100% !important;
            margin-left: 0 !important;
        }
        .main-wrapper .page-wrapper .page-content {
            margin-top: 20px;
        }
        .navbar {
            width: 100% !important;
            left: 0 !important;
            background: linear-gradient(153.85deg, #ffffff 0%, #ffffff 98.59%) !important;
            border: none !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .navbar .navbar-nav .nav-item .btn {
            float: right !important;
        }
        @media (max-width: 991.98px) {
            .navbar-brand img {
                height: 40px !important;
                transition: all 0.3s ease;
            }
            .navbar-toggler {
                padding: 4px 8px !important;
                transform: scale(0.9);
                transition: all 0.3s ease;
            }
            .navbar {
                padding: 0.6rem 1rem !important;
            }
            .navbar-collapse {
                position: absolute !important;
                top: 70px;
                right: 0;
                left: auto;
                background-color: #fff !important;
                padding: 1rem 1.2rem;
                border-radius: 12px 0 0 12px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
                width: auto;
                min-width: 240px;
                z-index: 1000;
            }
            .navbar-right-group {
                width: 100%;
            }
            .nav-links {
                width: 100%;
                display: flex;
                flex-direction: column !important;
                align-items: flex-start !important;
                margin-right: 0 !important;
                margin-bottom: 10px;
            }
            .nav-links .nav-item {
                width: 100%;
                margin: 0 !important;
            }
            .nav-links .nav-link {
                padding: 8px 12px !important;
                width: 100%;
                text-align: left !important;
            }
            .navbar-nav {
                width: 100%;
                flex-direction: column !important;
                align-items: flex-start !important;
            }
            .navbar-nav .nav-item a:not(.btn) {
                text-align: left !important;
            }
            .navbar-nav .nav-item,
            .navbar-nav .nav-item .btn {
                width: 100%;
                margin: 6px 0 !important;
                text-align: center;
            }
            .nav-profile .dropdown-menu {
                position: relative;
                transform: none !important;
                width: 100%;
                margin-top: 5px;
                border: none;
                box-shadow: none;
            }
        }
        /* Tombol carousel umum */
        .carousel-control-prev,
        .carousel-control-next {
            width: auto;
            background: none;
            border: none;
            opacity: 0.9;
            z-index: 5;
        }

        .carousel-control-prev {
            left: 25px;
        }

        .carousel-control-next {
            right: 25px;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
        width: 45px;
        height: 45px;
        background-size: 50%;
        background-repeat: no-repeat;
        background-position: center;
        border-radius: 50%;
        transition: all 0.3s ease;
        }

        /* SVG panah putih asli Bootstrap */
        .carousel-control-prev-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
        }

        .carousel-control-next-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 16 16'%3E%3Cpath d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        }

        /* Hover efek: lingkaran lebih terang dan sedikit membesar */
        .carousel-control-prev-icon:hover,
        .carousel-control-next-icon:hover {
            background-color: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            transform: scale(1.1);
        }

        /* Hilangkan teks "Previous" dan "Next" */
        .carousel-control-prev span.visually-hidden,
        .carousel-control-next span.visually-hidden {
            display: none !important;
        }


        .header {
            position: relative;
            width: 100%;
            height: auto;
            z-index: 2;
            overflow: hidden;
        }
        .header img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }
        .carousel-item {
            position: relative;
            width: 100%;
            height: auto;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        .carousel-item img {
            width: 100%;
            height: auto;
            object-fit: cover;
            display: block;
        }
        .overlay-black {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        .text-header {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            color: white;
            padding: 1rem;
            width: 90%;
            text-align: center;
        }
        .filter-black {
            position: absolute;
            background: black !important;
            filter: opacity(70%);
            width: 100%;
            height: 650px;
            z-index: 3;
        }
        @media (max-width: 991px) {
            .carousel-item {
                height: 470px;
            }
            .filter-black {
                height: 470px;
            }
            .text-header {
                padding-top: 100px;
                width: 85% !important;
            }
            .img-header {
                display: none !important;
            }
        }
        @media (max-width: 768px) {
            .carousel-item img {
                height: 70vh;
            }
            .text-header h1 {
                font-size: 22px;
            }
            .text-header h3 {
                font-size: 16px;
            }
        }
        @media (max-width: 640px) {
            .navbar .navbar-content {
                width: 100% !important;
                height: 100% !important;
                align-items: center !important;
            }
            .left {
                display: block !important;
                margin-left: 0 !important;
            }
            .carousel-item{
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .img-carousel {
                height: 820px !important;
                background-position: center !important;
                background-repeat: no-repeat !important;
                object-fit: cover !important;
            }
            .filter-black {
                height: 820px;
            }
            .text-header {
                padding-top: 150px;
                padding-left: 20px;
                width: 90% !important;
            }
            .search-form {
                display: none !important;
                margin: 0 !important;
            }
            .footer-landing {
                padding-bottom: 100px !important;
                z-index: 97 !important;
            }
            .nav-bar-bottom {
                opacity: 100%;
                background: white;
                position: fixed;
                z-index: 999;
                bottom: 0;
                left: 0;
                height: 70px;
                border-radius: 15px 15px 0 0;
                width: 100% !important;
                box-shadow: 0 0 10px 10px rgba(105, 105, 105, 0.164);
            }
        }
        .nav-bar-bottom {
            opacity: 0%;
            background: white;
            position: fixed;
            z-index: 999;
            bottom: 0;
            left: 0;
            height: 70px;
            border-radius: 15px 15px 0 0;
            width: 100% !important;
            box-shadow: 0 0 10px 10px rgba(105, 105, 105, 0.164);
        }
        .search-status {
            width: 100%;
            border-radius: 50px;
            border: 1px solid rgb(186, 186, 186);
            padding: 15px 25px;
        }
        .search-status:focus {
            border: 1px solid #13903d;
        }
        .footer-landing {
            z-index: 9999 !important;
        }
        .section-title {
            font-weight: 700;
            font-size: 26px;
            color: #222;
            text-align: center;
            margin-bottom: 20px;
        }
        .underline {
            width: 80px;
            height: 3px;
            background-color: #0d6efd;
            margin: 0 auto 40px auto;
            border-radius: 10px;
        }
        .feature-card {
            border: none;
            min height: 230px;
            border-radius: 12px;
            padding: 30px 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.1);
        }
        .feature-card i {
            font-size: 42px;
            margin-bottom: 10px;
        }
        .feature-card h6 {
            font-size: 18px;
            margin-top: 8px;
            font-weight: 700;
        }
        .feature-card p {
            font-size: 14px;
            line-height: 1.6;
            margin-top: 5px;
        }

        /* ======= Testimoni Alumni ======= */
        .testimonial {
            background-color: #f9f9f9;
            padding: 50px 0;
            border-radius: 20px;
        }
        .testimonial-card {
            background: #fff;
            border: none;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: 0.3s ease;
            height: 100%;
        }
        .testimonial-card:hover {
            transform: translateY(-5px);
        }
        .testimonial-card p {
            font-style: italic;
            color: #555;
        }
        .testimonial-card h6 {
            margin-top: 15px;
            font-weight: 600;
            color: #0d6efd;
        }
    </style>
    <script src="{{ asset('/assets/js/carousel-rtl.js') }}"></script>
    <script src="{{ asset('/assets/js/carousel.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi Carousel Anda
            var myCarousel = document.querySelector('#banner_carrousel')
            if (myCarousel) {
                var carousel = new bootstrap.Carousel(myCarousel, {
                    wrap: true,
                    interval: 10000,
                });
            }
        });
    </script>
</head>
<body> 
    <div class="main-wrapper"> 
        <div class="page-wrapper"> 
            @unless(isset($hideHeader) && $hideHeader)  
            @include('includes.nav_user') @endunless   
            <div class="page-content"> @yield('content') 
            </div>  {{-- KODE YANG DITAMBAHKAN UNTUK MENYEMBUNYIKAN FOOTER --}} 
                @unless(isset($hideFooter) && $hideFooter)  
                @include('includes.footer_user') 
                @endunless 
        </div> 
    </div> 
    @include('includes.script')

    {{-- Tempat khusus untuk script tambahan di halaman tertentu --}}
    @yield('scripts')
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
        
    {{-- Feather Icons hanya untuk halaman utama --}}
    @if (Request::is('/'))
    <script src="https://unpkg.com/feather-icons@4.29.2/dist/feather.min.js?v=1"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                feather.replace();
            });
        </script>
    @endif
</body>
</html>