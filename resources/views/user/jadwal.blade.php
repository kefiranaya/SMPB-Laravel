@extends('layouts.landing')
@php
    $hideHeader = true;
    $hideFooter = true;
@endphp
@section('title')
Jadwal Pendaftaran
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
<div class="container-fluid pt-5 pb-5" id="jadwal-pendaftaran"> 
    <div class="row justify-content-center">

        <div class="col-12 text-center font-weight-bold h4 mb-3 mt-4">Jadwal Pendaftaran</div>

        <div class="col-12 mb-3 d-flex justify-content-center">
            <hr class="" style="width: 100px; border-top: solid #0d6efd">
        </div>

        @if ($data)
            <div class="col-12 col-lg-10 col-md-10 mb-3">
                <div class="col-12 mb-1">
                    <img src="{{ asset('assets/uploads/landing/'.$data->file) }}" 
                         class="img-jadwal"
                         width="100%" 
                         alt="Jadwal Pendaftaran">
                </div>
            </div>
        @else
            <div class="col-12 col-lg-10 col-md-10 mb-3">
                <div class="alert alert-info text-center" role="alert">
                    <i data-feather="info" class="mr-2"></i> 
                    Maaf, informasi jadwal pendaftaran belum tersedia saat ini.
                </div>
            </div>
        @endif
        
    </div>
</div>
@endsection
