@extends('layouts.landing')
@section('title')
Penerimaan Peserta Didik Baru
@endsection
@section('content')

{{-- Memanggil konten alur pendaftaran yang kini memiliki id="alur-pendaftaran" --}}
@include('includes.syarat_pendaftaran', ['categories' => $categories])
@include('includes.alur_pendaftaran_content', ['data' => $alur])

@include('includes.jadwal_content', ['data' => $jadwal])



<script>
    // Memastikan feather.replace() dijalankan setelah semua elemen yang membutuhkan ikon dimuat
    feather.replace();
</script>

@endsection