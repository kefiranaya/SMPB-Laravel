@extends('layouts.landing')

@section('title')
Alur Pendaftaran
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
    @if (isset($data) && $data)
        {{-- Hanya include jika $data ada dan tidak null --}}
        @include('includes.alur_pendaftaran_content', ['alur' => $alur])
    @else
        <p class="text-center text-danger">Informasi Alur Pendaftaran Belum Tersedia.</p>
    @endif
</div>
@endsection
