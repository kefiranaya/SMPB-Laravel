<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" style="padding: 1rem;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        
        <a class="navbar-brand me-auto" href="#">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo 1" class="img-fluid" style="height:50px; margin-right: 10px;">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="Logo 2" class="img-fluid" style="height:50px;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarRightContent" aria-controls="navbarRightContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarRightContent" style="justify-content: flex-end;">
            <div class="navbar-right-group d-flex align-items-center flex-lg-row flex-column">
            
            <ul class="nav-links navbar-nav flex-row flex-lg-row flex-column" style="margin: 0; padding: 0; margin-right: 20px;"> 
                <li class="nav-item" style="margin-right: 25px;">
                    <a href="/" class="text-decoration-none nav-link" style="font-size: 16px; color: #6c757d; font-weight: bold; padding-left: 0;">Beranda</a>
                </li>
                <li class="nav-item" style="margin-right: 25px;">
                    <a href="/#syarat-pendaftaran" class="text-decoration-none nav-link" style="font-size: 16px; color: #6c757d; font-weight: bold; padding-left: 0;">Persyaratan</a>
                </li>
                <li class="nav-item" style="margin-right: 25px;">
                    {{-- Ubah ke ID selector, misalnya #alur-pendaftaran, untuk navigasi ke section di halaman yang sama --}}
                    <a href="/#alur-pendaftaran" class="text-decoration-none nav-link" style="font-size: 16px; color: #6c757d; font-weight: bold; padding-left: 0;">Alur Pendaftaran</a>
                </li>
                <li class="nav-item" style="margin-right: 25px;">
                    <a href="/#jadwal-pendaftaran" class="text-decoration-none nav-link" style="font-size: 16px; color: #6c757d; font-weight: bold; padding-left: 0;">Jadwal</a>
                </li>
                <li class="nav-item" style="margin-right: 25px;">
                    <a href="{{ route('cek_status_pendaftaran') }}" class="text-decoration-none nav-link" style="font-size: 16px; color: #6c757d; font-weight: bold; padding-left: 0;">Status Pendaftaran</a>
                </li>
            </ul>

            <ul class="navbar-nav flex-row flex-lg-row flex-column align-items-center"> 
                @guest
                <li class="nav-item" style="margin-right: 10px;">
                    <a class="btn btn-outline-primary" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary text-white" href="{{ route('daftar') }}">Daftar</a>
                </li>
                @else
                @php
                    $name = explode(' ',Auth::user()->name);
                @endphp
                {{-- MODIFIKASI DIMULAI DI SINI --}}
                <li class="nav-item nav-profile my-1">
                    {{-- Tombol ini sekarang langsung mengarah ke 'home' dan bukan lagi dropdown --}}
                    <a class="btn btn-primary text-white p-2 w-100 text-center" 
                       href="{{ route('home') }}" 
                       role="button">
                        {{-- Menggunakan teks "Beranda Admin" atau "Beranda Saya" lebih jelas daripada hanya nama --}}
                        Beranda {{ $name[0] }} 
                    </a>
                </li>
                {{-- MODIFIKASI BERAKHIR DI SINI --}}
                @endguest
            </ul>
        </div>
    </div>
</nav>
<hr/>
    
<div id="banner_carrousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('assets/images/rt.webp') }}" class="d-block w-100" alt="...">
            <div class="overlay-black"></div>
        </div>

        <div class="carousel-item">
            <img src="{{ asset('assets/images/tyu.jpeg') }}" class="d-block w-100" alt="...">
            <div class="overlay-black"></div>
        </div>

        <div class="carousel-item">
            <img src="{{ asset('assets/images/ty.jpg') }}" class="d-block w-100" alt="...">
            <div class="overlay-black"></div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#banner_carrousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#banner_carrousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

    <div class="text-header text-center text-white">
        <h1 class="mb-3">Selamat Datang di</h1>
        <h1 class="mb-3">Portal Sistem Penerimaan Murid Baru (SPMB)</h1>
        <h3 style="font-weight: normal; font-size: 18px;">
            Yayasan Pendidikan dan Persekolahan Katolik
        </h3>
        <h3 style="font-weight: normal; font-size: 18px;">
            SMA YPPK Yos Sudarso Merauke
        </h3>
        <div class="d-flex justify-content-center mt-4">
            {{-- Tombol 'Tentang Kami' dengan style asli dan href mutlak --}}
            <a href="https://sekolah.data.kemendikdasmen.go.id/profil-sekolah/2D47C90D-31F7-48E0-93D5-B1424546178C" 
               class="btn btn-warning" 
               style="background-color:#f2e094; margin-right: 15px;"> 
                Tentang Kami
            </a>
            
            {{-- Tombol 'Daftar Sekarang' --}}
            <a href="{{ route('daftar') }}" class="btn btn-primary text-white">
                Daftar Sekarang
            </a>
        </div>
    </div>
</div>