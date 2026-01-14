@extends('layouts.landing')
@php
    $hideHeader = true;
    $hideFooter = true;
@endphp
@section('title')
Syarat dan Pendaftaran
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
    .img-jadwal {
        display: block; 
        margin: 0 auto; 
        max-width: 100%; 
        height: auto;
    }
</style>
@endsection
@section('content')
<div class="container-fluid pt-5 pb-5"> 
    <div class="row">
        <div class="col-12 text-center font-weight-bold h4 mb-3 mt-4">Syarat Pendaftaran</div>
        <div class="col-12 mb-3 d-flex justify-content-center">
            <hr class="" style="width: 100px; border-top: solid #0d6efd">
        </div>
        <div class="col-12 col-lg-9 col-md-9 mb-3">
            <div class="col-12 mb-1">
                @if (isset($categories))
                @foreach ($categories as $index => $category)
                    <table class="mb-2">
                        <tbody>
                            @php
                                $Persyaratan = \App\Models\Persyaratan::where('id_category', $category->id)
                                    ->where(function ($query) {
                                        $query->where('sub_persyaratan', '')->orWhereNull('sub_persyaratan');
                                    })
                                    ->orderBy('number', 'ASC')
                                    ->get();
                            @endphp
                            @if (count($Persyaratan) != 0)
                                <tr class="font-weight-bold" style="font-size:20px;">
                                    <td style="width:30px !important">{{ ++$index }}.</td>
                                    <td colspan="3">{{ $category->name }}</td>
                                </tr>
                                @foreach ($Persyaratan as $number => $persyaratan)
                                    @php
                                        $sub_persyaratan = \App\Models\Persyaratan::where('sub_persyaratan',$persyaratan->id)->where('id_category',$category->id)->orderBy('number', 'ASC')->get();
                                    @endphp
                                    <tr style="font-size:15px;">
                                        <td></td>
                                        <td style="width:30px !important">{{ ++$number }}. </td>
                                        <td colspan="2">{{  $persyaratan->name }}</td>
                                    </tr>
                                    @php
                                        $abjad = ['a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z'];
                                    @endphp
                                    @foreach ($sub_persyaratan as $no => $sp)
                                        <tr style="font-size:15px;">
                                            <td></td>
                                            <td></td>
                                            <td style="width:30px !important">{{ $abjad[$no] }}. </td>
                                            <td>{{  $sp->name }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                @endforeach
                <br><br>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
