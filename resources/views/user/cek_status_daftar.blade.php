@extends('layouts.landing')
@section('title')
Cek Status Pendaftaran
@endsection
@section('css')
<style>
    .header, .carousel, #banner_carrousel {
        display: none !important;
    }
    .header{display: none;}
    .carousel{display: none;}

    table, td, tr, th {
        vertical-align: top !important;
    }
    
    .table-syarat {
        width: 100%;
        border-collapse: collapse;
    }

    .table-syarat td {
        padding: 5px 0;
        line-height: 1.5;
    }
    .font-weight-bold {
        font-weight: 700 !important;
    }
    .img-alur {
        display: block;
        margin: 0 auto;
        max-width: 100%; 
        height: auto;
    }
</style>
@endsection
@section('content')
<div class="container-fluid pt-5 pb-5"> 
    {{-- ... (Header dan Form) ... --}}
    <div class="row">
        <div class="col-12 text-center font-weight-bold h4 mb-3">Cek Status Pendaftaran</div>
        <div class="col-12 mb-3 d-flex justify-content-center">
            <hr class="" style="width: 100px; border-top: solid #0d6efd">
        </div>
        <div class="col-12">
            <div class="row mb-4">
                <form action="" class="col-12 col-lg-8 col-md-8 mx-auto d-flex">
                    @csrf
                    <input type="text" class="w-100 search-status mr-4" name="pencarian" placeholder="Cari berdasarkan NISN">
                    <span>
                        <button type="submit" class="btn btn-green" style="width: 100%; height: 100%;border-radius:100%">
                            <i class="text-white" data-feather="search"></i>
                        </button>
                    </span>
                </form>
            </div>
            
            @if (isset($_GET['pencarian']) && $_GET['pencarian'] != '')
                @php
                    $pencarian = $_GET['pencarian'];
                    $is_valid_nisn = is_numeric($pencarian) && strlen($pencarian) == 10;
                @endphp
                @if(!$is_valid_nisn)
                    <div class="col-12 col-lg-8 col-md-8 d-flex mx-auto">
                        <div class="alert alert-danger w-100" role="alert">
                            <h4 class="alert-heading mb-2">Pencarian Gagal</h4>
                            <p>NISN harus berupa **10 digit angka**.</p>
                        </div>
                    </div>
                @else
                    @if (count($data) == 0 || $data == null) 
                        <div class="col-12 col-lg-8 col-md-8 d-flex mx-auto">
                            <div class="alert alert-info w-100" role="alert">
                                <h4 class="alert-heading mb-2">Maaf, data anda tidak ditemukan.</h4>
                                <p>NISN yang Anda masukkan tidak terdaftar. Silahkan coba lagi !</p>
                            </div>
                        </div>
                    @else
                        {{-- 3. ELSE: Data DITEMUKAN --}}
                        <div class="row mt-5 pt-3 px-3">
                            @foreach ($data as $x)
                                <div class="col-12 col-lg-8 col-md-8 mx-auto bg-white p-4 card-status-pendaftaran mb-3 text-black">
                                    <div class="row">
                                        <div class="col-4 col-lg-2 col-md-2">
                                            @if($x->photo == null)
                                                <img src="{{ asset('assets/images/placeholder.jpg') }}" width="80px" height="100px"  style="border-radius: 10px;object-fit:cover" alt="">
                                            @else
                                                <img src="{{ asset('assets/uploads/calon siswa/'.$x->photo) }}" width="80px" height="100px"  style="border-radius: 10px;object-fit:cover" alt="">
                                            @endif
                                        </div>
                                        <div class="col-8 col-lg-6 col-md-6">
                                            <div class="row">
                                                <div class="col-12 col-lg-12 col-md-12 mb-2">
                                                    <h5 class="text-green">
                                                        {{ $x->nama_lengkap }}
                                                    </h5>
                                                </div>
                                                <div class="col-12 col-lg-6 col-mg-6 mb-2">
                                                    <small>Status</small>
                                                    @if ($x->status == "Lulus")
                                                        <h5 class="text-green">
                                                            Dinyatakan {{ $x->status }}
                                                        </h5>
                                                    @elseif ($x->status == "Calon Pendaftar")
                                                        <h5 class="text-orange">
                                                            Proses Pengecekan
                                                        </h5>
                                                    @else
                                                        <h5 class="text-danger">
                                                            Dinyatakan Tidak Lulus
                                                        </h5>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 col-md-4">
                                            <div class="row">
                                                @if ($x->status == "Lulus")
                                                    <div class="col-12 mb-2">
                                                        <a  target="_blank"  href="{{ route('print_kartu_peserta',['nama_lengkap'=>$x->nama_lengkap,'id'=>$x->id_siswa]) }}" class="btn btn-green text-white float-right btn-icon-text py-1">
                                                            <i class="text-white" data-feather="printer" width="16" class="btn-icon-prepend"></i>
                                                            <span class="ml-2">Cetak Kartu</span>
                                                        </a>
                                                    </div>
                                                    @if ($x->jalur == "Regular")
                                                        @php
                                                            $nilai_test = \App\Models\NilaiTest::where('id_siswa',$x->id_siswa)->first();
                                                        @endphp
                                                        @if ($nilai_test != null)
                                                            <div class="col-12 mb-2">
                                                                <button class="btn btn-primary text-white float-right btn-icon-text py-1">
                                                                    <i class="text-white" data-feather="star" width="16" class="btn-icon-prepend"></i>
                                                                    <span class="ml-2">Nilai Tes : {{ $nilai_test->nilai }}</span>
                                                                </button>
                                                            </div>
                                                        @else
                                                            <div class="col-12 mb-2">
                                                                <button class="btn btn-primary text-white float-right btn-icon-text py-1">
                                                                    <i class="text-white" data-feather="star" width="16" class="btn-icon-prepend"></i>
                                                                    <span class="ml-2">Nilai Tes : -</span>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    @endif
                                                @elseif ($x->status == "Tidak Lulus")
                                                    <div class="col-12 mb-2">
                                                        <button disabled
                                                            class="btn btn-secondary text-white float-right btn-icon-text py-1">
                                                            <i class="text-white" data-feather="printer" width="16" class="btn-icon-prepend"></i>
                                                            <span class="ml-2">Cetak Kartu</span>
                                                        </button>
                                                    </div>
                                                    <div class="col-12 mb-2">
                                                        <button disabled
                                                            class="btn btn-secondary text-white float-right btn-icon-text py-1">
                                                            <i class="text-white" data-feather="printer" width="16" class="btn-icon-prepend"></i>
                                                            <span class="ml-2">Cetak Kartu</span>
                                                        </button>
                                                    </div>
                                                @else
                                                    <div class="col-12 mb-2">
                                                        <a  target="_blank"  href="{{ route('print_kartu_peserta',['nama_lengkap'=>$x->nama_lengkap,'id'=>$x->id_siswa]) }}" class="btn btn-green text-white float-right btn-icon-text py-1">
                                                            <i class="text-white" data-feather="printer" width="16" class="btn-icon-prepend"></i>
                                                            <span class="ml-2">Cetak Kartu</span>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif {{-- Tutup IF count($data) == 0 atau $data == null --}}
                @endif {{-- Tutup IF !$is_valid_nisn --}}
            
            @endif {{-- Tutup IF isset($_GET['pencarian']) --}}
        </div>
    </div>
</div>
@endsection
