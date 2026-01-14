<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">SPMB<span> ONLINE</span></a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item @yield('dashboard')">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="link-icon" data-feather="home"></i>
                    <span class="link-title">Beranda</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('web_ppdb') }}" class="nav-link">
                    <i class="link-icon" data-feather="globe"></i>
                    <span class="link-title">Visit Website</span>
                </a>
            </li>
            <li class="nav-item nav-category">SPMB</li>
            @php
                // Variabel PHP harus tetap berada di luar link agar bisa diakses
                $total['calon_regular'] = \App\Models\CalonPeserta::where('jalur', 'Regular')->where('status','Calon Pendaftar')->count();
            @endphp
            <li class="nav-item">
                <a href="{{ route('calon_regular') }}" class="nav-link @yield('regular')">
                    <i class="link-icon" data-feather="users"></i>
                    <span class="link-title">Data Calon Murid ({{ $total['calon_regular'] }})</span>
                </a>
            </li>
            <li class="nav-item @yield('tes')">
                <a href="{{ route('input_hasil_tes') }}" class="nav-link">
                    <i class="link-icon" data-feather="database"></i>
                    <span class="link-title">Input Hasil Tes</span>
                </a>
            </li>
            <li class="nav-item @yield('berkas')">
            </li>
            <li class="nav-item ">
                <a class="nav-link" data-toggle="collapse" href="#seleksi" role="button" aria-expanded="false" aria-controls="forms">
                    <i class="link-icon" data-feather="users"></i>
                    <span class="link-title">Hasil Seleksi</span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                @php
                    $total['lulus'] = \App\Models\CalonPeserta::where('status','Lulus')->count();
                    $total['tidak_lulus'] = \App\Models\CalonPeserta::where('status','Tidak Lulus')->count();
                @endphp
                <div class="collapse" id="seleksi">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="{{ route('peserta_lolos') }}" class="nav-link @yield('peserta_lolos')">Lulus ({{ $total['lulus'] }})</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('peserta_reject') }}" class="nav-link @yield('peserta_reject')">Tidak Lulus ({{ $total['tidak_lulus'] }})</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="{{ route('peserta_lolos_print') }}" class="nav-link @yield('peserta_lolos_print')">
                    <i class="link-icon" data-feather="book"></i>
                    <span class="link-title">Data Peserta Lulus</span>
                </a>
            </li>
            <li class="nav-item nav-category">Master</li>
            <li class="nav-item ">
                <a class="nav-link" data-toggle="collapse" href="#persyaratan" role="button" aria-expanded="false" aria-controls="forms">
                    <i class="link-icon" data-feather="clipboard"></i>
                    <span class="link-title">Persyaratan</span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="persyaratan">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="{{ route('persyaratan_pendaftaran_umum') }}" class="nav-link @yield('persyaratan_pendaftaran_umum')">Umum</a>
                        </li>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('persyaratan_pendaftaran_daftar_ulang') }}" class="nav-link @yield('persyaratan_pendaftaran_daftar_ulang')">Daftar Ulang</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('persyaratan_pendaftaran_lain_lain') }}" class="nav-link @yield('persyaratan_pendaftaran_lain_lain')">Lainnya</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item @yield('jadwal')">
                <a href="{{ route('jadwal_pendaftaran_admin') }}" class="nav-link">
                    <i class="link-icon" data-feather="calendar"></i>
                    <span class="link-title">Jadwal Pendaftaran</span>
                </a>
            </li>
            <li class="nav-item @yield('jadwal_test')">
                <a href="{{ route('jadwal_test') }}" class="nav-link">
                    <i class="link-icon" data-feather="clock"></i>
                    <span class="link-title">Jadwal Tes</span>
                </a>
            </li>
            <li class="nav-item @yield('alur_pendaftaran')">
                <a href="{{ route('alur_pendaftaran_admin') }}" class="nav-link">
                    <i class="link-icon" data-feather="layers"></i>
                    <span class="link-title">Alur Pendaftaran</span>
                </a>
            </li>
            <li class="nav-item nav-category">Akun</li>
            @if(Auth::user()->role == 'Root')
                <li class="nav-item @yield('akun_pegawai')">
                    <a href="{{ route('akun_pegawai') }}" class="nav-link">
                        <i class="link-icon" data-feather="user"></i>
                        <span class="link-title">Akun pegawai</span>
                    </a>
                </li>
            @endif
            <li class="nav-item">
                <a href="{{ route('akun_saya') }}" class="nav-link @yield('akun_saya')">
                    <i class="link-icon" data-feather="settings"></i>
                    <span class="link-title">Pengaturan</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
