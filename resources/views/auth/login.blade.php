@extends('layouts.loginRegister')
    
@section('title')
Login
@endsection

@section('script')
<script>
    $("#form_login").submit(function(){
        // Nonaktifkan tombol
        document.getElementById('submit_button').disabled = true;
        
        // Sembunyikan teks "Masuk Admin" dan Tampilkan Spinner
        $('#button_text').hide(); 
        $('#spinner').removeClass('d-none').addClass('d-inline-block');
        
        // Logika submit form akan berjalan otomatis
    });
</script>
@endsection

@section('content')
<div class="page-wrapper full-page"> 
    <div class="page-content d-flex align-items-center justify-content-center w-100"> 
        
        @guest
            @if (Route::has('login'))
                
                <div class="row w-100 mx-0 h-100" style="margin: 0;">
                    
                    {{-- BLOK KIRI: BACKGROUND BIRU (Header / Full Height) --}}
                    <div class="col-md-6 d-flex align-items-center justify-content-center" style="background-color: #4169E1; height: 100vh; position: relative;"> 
                        
                        {{-- TOMBOL PANAH KEMBALI --}}
                        <a href="/" class="back-link" aria-label="Kembali ke Beranda">
                            &#x2190;
                        </a>
                        
                    </div>
                    
                    {{-- BLOK KANAN: FORM LOGIN --}}
                    <div class="col-md-6 d-flex align-items-center justify-content-center" style="background-color: white; height: 100vh;">
                        
                        <div class="auth-page-form" style="width: 380px;">
                            
                            <h2 style="color: #1f3d7a; font-size: 28px; margin-bottom: 20px;">Selamat Datang Kembali</h2>
                            
                            <p class="text-muted" style="margin-bottom: 40px; font-size: 16px;">Gunakan username dan kata sandi yang telah terdaftar untuk mengakses portal administrator.</p>
                            
                            <form id="form_login" method="POST" action="{{ route('login') }}">
                                @csrf
                                
                                {{-- INPUT EMAIL --}}
                                <div class="form-group mb-4">
                                    <label for="username" style="font-weight: bold;">Email</label>
                                    <input type="text" class="form-control" id="username" name="email" placeholder="Masukkan email anda" required style="padding: 10px; border-radius: 8px;">
                                </div>
                                
                                {{-- INPUT KATA SANDI --}}
                                <div class="form-group mb-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label for="password" style="font-weight: bold;">Kata Sandi</label>
                                    </div>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi anda" required style="padding: 10px; border-radius: 8px;">
                                </div>
                                
                                {{-- BUTTON MASUK --}}
                                <div class="text-center">
                                    <button type="submit" id="submit_button" class="btn btn-primary btn-block" style="background-color: #5d81b8; border-color: #5d81b8; padding: 10px; font-size: 16px; border-radius: 8px; width: 100%;">
                                        <span id="button_text">Masuk Admin</span>
                                        <div class="spinner-border spinner-border-sm text-light ml-2 d-none" id="spinner" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                </div>
            @endif
        @else
            {{-- ... (Bagian ELSE - Pengguna sudah login) ... --}}
            <div class="auth-page w-100 mx-0">
                <div class="col-md-6 col-lg-4 mx-auto">
                    <div class="card shadow login-card">
                        <div class="card-body text-center">
                            <h4>Selamat datang, {{ Auth::user()->name }}!</h4>
                            <a href="{{ route('home') }}" class="btn btn-warning btn-block mt-3">Kembali ke beranda</a>
                            <a href="{{ route('logout') }}" class="btn btn-danger btn-block mt-2" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endguest
    </div>
</div>

@endsection