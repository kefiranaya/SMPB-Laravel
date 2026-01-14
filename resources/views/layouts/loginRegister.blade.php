<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>@yield('title') - {{ config('app.name') }}</title>

        {{-- Pastikan Bootstrap 5 dimuat di sini atau di includes.css --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

        @include('includes.head')
        @include('includes.css')

        <style type="text/css">
            /* --- Gaya Umum Default (Layar Besar) --- */
            .back-link {
                position: absolute; 
                top: 30px;
                left: 30px;
                z-index: 1000;
                font-size: 30px; 
                color: white; 
                text-decoration: none;
                padding: 5px;
            }
            
            html, body {
                height: 100%;
                margin: 0;
                padding: 0;
            }
            .page-wrapper.full-page {
                min-height: 100vh; 
                height: 100%;
            }
            .page-content {
                padding: 0 !important;
                margin: 0 !important;
                height: 100%;
                min-height: 100vh; 
            }
            .page-content > .row {
                height: 100% !important; 
                display: flex; /* Penting untuk responsif */
            }
            .col-md-6 {
                height: 100vh !important; 
            }

            .spinner-border {
                width: 16px !important;
                height: 16px !important;
                margin-bottom: 2px !important;
                display: none; /* Default: Sembunyikan spinner */
            }

            /*
              =======================================================
              RESPONSIVE CSS (Header Biru 60px)
              Target: max-width: 767.98px (Perangkat Seluler)
              =======================================================
            */
            @media (max-width: 767.98px) {
                
                /* Reset wrapper yang Anda setel ke background image di media query lama */
                .main-wrapper .page-wrapper {
                    background: none; 
                    height: auto;
                    min-height: 100vh;
                }

                /* Memaksa kolom untuk bertumpuk vertikal */
                .page-content > .row {
                    flex-direction: column;
                }

                /* BLOK KIRI (Area Biru) - Diubah menjadi Header Kecil (Navbar Style) */
                /* Selector: kolom pertama di row */
                .page-content > .row > .col-md-6:first-child { 
                    height: 60px !important; /* Tinggi tetap 60px */
                    width: 100%;
                    order: 1; /* Posisikan di atas form */
                    /* Hapus align-items/justify-content dari inline style */
                    align-items: center !important; 
                    justify-content: center !important; 
                }

                /* Panah Kembali - Posisikan ulang di tengah vertikal header 60px */
                .back-link {
                    left: 20px; 
                    top: 50%; 
                    transform: translateY(-50%); 
                }
                
                /* BLOK KANAN (Form Login) - Mengambil sisa ruang */
                /* Selector: kolom terakhir di row */
                .page-content > .row > .col-md-6:last-child { 
                    height: auto !important; 
                    min-height: calc(100vh - 60px); 
                    width: 100%;
                    order: 2; 
                    padding: 40px 20px !important; /* Padding Form */
                    /* Pastikan background putihnya tetap ada untuk menutupi body */
                    background-color: white !important; 
                }
                
                /* Sesuaikan lebar form */
                .auth-page-form {
                    width: 100% !important; 
                    max-width: 90%; 
                }

                /* Overwrite style card lama Anda untuk form login */
                .card{
                    background-color: white !important; 
                    backdrop-filter: none;
                    -webkit-backdrop-filter: none;
                    padding-left: 15px; 
                    padding-right: 15px;
                    border: 1px solid #eee; /* Tambahkan sedikit border jika perlu */
                }
            }
        </style>
    </head>
    <body>
        <div class="main-wrapper">
            @yield('content')
        </div>

        {{-- Pastikan jQuery dimuat sebelum skrip Anda, karena Anda menggunakan sintaks $() --}}
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

        @include('includes.script')
        @yield('script')
    </body>
</html>