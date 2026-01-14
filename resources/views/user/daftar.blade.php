@extends('layouts.landing')
@section('title')
Form Pendaftaran
@endsection
@section('css')
<style>
    /* Reset margin/padding body agar menempel & set background putih */
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        overflow-x: hidden; /* Mencegah scroll horizontal */
        background-color: #ffffff !important; /* Pastikan background putih */
    }

    /* Agar Card menyatu dengan background (opsional, jika ingin border hilang juga) */
    .card {
        background-color: #ffffff;
        border: none !important;     /* Hilangkan garis pinggir */
        box-shadow: none !important; /* Hilangkan bayangan */
    }

    .header, .carousel, #banner_carrousel {
        display: none !important;
    }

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
    
    .form-wrapper {
        max-width: 800px;
        width: 100%;
        margin: 0 auto; 
        padding-top: 2rem;
        padding-bottom: 2rem;
    }

    .img-alur {
        display: block;
        margin: 0 auto;
        max-width: 100%; 
        height: auto;
    }
</style>
    <link rel="stylesheet" href="{{ asset('/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('../../../assets/css/other/dropify.min.css') }}">
@endsection

@section('script')
    <script src="{{ asset('../../../assets/js/dropify.min.js') }}"></script>
    <script>
        $('.dropify').dropify({
            messages: {
                default: 'Drag or upload your file here',
                replace: 'Drag or upload your file here',
                remove:  'Remove',
                error:   'Error, Check your image properties'
            },
        });
    </script>
    <script src="{{ asset('/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker.js') }}"></script>
    <script>
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });;
        function send_form_regis(){
            event.preventDefault();
            Swal.fire({
                title:'Apakah anda sudah mengisi data dengan benar?',
                text:  'Data yang telah dikirim tidak bisa diubah',
                icon: 'warning',
                showConfirmButton: true,
                showCancelButton: true,
                cancelButtonText: "Cek Kembali",
                confirmButtonText: "Daftar",
                confirmButtonColor: "#138119",
                cancelButtonColor: "#c8c8c8",
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#form_pendaftaran_siswa').submit();
                }
            })
        }
        $("#form_pendaftaran_siswa").submit(function(){
            document.getElementById('submit_button').disabled = true;
            $('#spinner').attr("style", "display:block");
        });
    </script>
@endsection

@section('content')
<div class="container-fluid p-0 m-0"> 
    <div class="row no-gutters m-0">
        
        <div class="col-12 text-center font-weight-bold h4 mb-3 mt-4">Form Pendaftaran</div>
        <div class="col-12 mb-3 text-center">
            <hr class="" style="width: 100px; display: inline-block;">
        </div>
        
        {{-- HAPUS bg-light DI SINI --}}
        <div class="col-12 mb-3 d-flex justify-content-center"> 
            <div class="form-wrapper">
                <form class="forms-sample" id="form_pendaftaran_siswa" method="POST" action="{{ route('form_pendaftaran_siswa') }}" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- CARD 1: IDENTITAS --}}
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Identitas Diri</label>
                            <div class="form-group">
                                <label for="name">Nama Lengkap*</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                    placeholder="nama lengkap sesuai ijazah SMP" 
                                    value="{{ old('name') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nik">Nomor Induk Kependudukan (NIK)*</label>
                                <input type="number" class="form-control" id="nik" name="nik" 
                                    placeholder="nomor kartu keluarga" 
                                    value="{{ old('ni') }}" required>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="tempat_lahir">Tempat Lahir*</label>
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" 
                                            placeholder="Kota/Kabupten" 
                                            value="{{ old('tempat_lahir') }}" required>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_lahir">Tanggal Lahir (tanggal/bulan/tahun)*</label>
                                        <div class="input-group date datepicker">
                                            <input type="text" name="tanggal_lahir"  id="tanggal_lahir"  class="form-control" 
                                                placeholder="Cth: 23/09/2004" value="{{ old('tanggal_lahir') }}" required/>
                                            <span class="input-group-addon"><i data-feather="calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin*</label>
                                <select class="form-control" name="jenis_kelamin" style="border-radius: 10px" data-width="100%">
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="d-block mb-2">Status Orang Asli Papua (OAP)*</label>
                                
                                {{-- HAPUS input hidden, kita tidak butuh lagi --}}
                                
                                <div class="d-flex">
                                    {{-- Pilihan 1: OAP --}}
                                    <div class="custom-checkbox-align mr-5">
                                        <input type="radio" 
                                            name="status_oap" 
                                            id="oap_ya" 
                                            value="OAP" 
                                            {{ old('status_oap') == 'OAP' ? 'checked' : '' }} 
                                            required>
                                        <label for="oap_ya" style="margin-left: 5px; cursor: pointer;">OAP</label>
                                    </div>

                                    {{-- Pilihan 2: Non OAP --}}
                                    <div class="custom-checkbox-align">
                                        <input type="radio" 
                                            name="status_oap" 
                                            id="oap_tidak" 
                                            value="Non OAP" 
                                            {{ old('status_oap') == 'Non OAP' ? 'checked' : '' }} 
                                            required>
                                        <label for="oap_tidak" style="margin-left: 5px; cursor: pointer;">Non-OAP</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="telepon">No Telepon (Aktif)*</label>
                                <input type="text" class="form-control" id="telepon" name="telepon" 
                                    placeholder="0821xxxxxxxx" 
                                    value="{{ old('telepon') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nomor_kss_kps">Nomor Kartu Perlindungan Sosial (KPS)*</label>
                                <input type="number" class="form-control" id="nomor_kss_kps" name="nomor_kss_kps" 
                                    placeholder="nomor kartu" 
                                    value="{{ old('nomor_kss_kps') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nomor_kip">Nomor Kartu Indonesia Pintar (KIP)*</label>
                                <input type="number" class="form-control" id="nomor_kip" name="nomor_kip" 
                                    placeholder="nomor kartu" 
                                    value="{{ old('nomor_kip') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="alamat_sekarang">Alamat*</label>
                                <textarea name="alamat_sekarang" class="form-control" id="alamat_sekarang" rows="4" 
                                        placeholder="Alamat Lengkap Sesuai KTP" required>{{ old('alamat_sekarang') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="desa_kelurahan">Desa/Kelurahan*</label>
                                <textarea name="desa_kelurahan" class="form-control" id="desa_kelurahan"  
                                        placeholder="" required>{{ old('desa_kelurahan') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="kecamatan">Kecamatan*</label>
                                <textarea name="kecamatan" class="form-control" id="kecamatan" 
                                        placeholder="" required>{{ old('kecamatan') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <br>
                    
                    {{-- CARD 2: ORANG TUA --}}
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Data Orang Tua/Wali</label>
                            <div class="form-group">
                                <label for="no_kk">No. Kartu Keluarga (KK)*</label>
                                <input type="number" class="form-control" id="no_kk" name="no_kk" 
                                    placeholder="16 digit nomor kartu keluarga" 
                                    value="{{ old('no_kk') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_ayah">Nama Ayah*</label>
                                <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" 
                                    placeholder="Nama Lengkap Ayah Sesuai KTP/KK" 
                                    value="{{ old('nama_ayah') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ayah">Pekerjaan Ayah*</label>
                                <input type="text" class="form-control" id="pekerjaan_ayah" name="pekerjaan_ayah" 
                                    value="{{ old('pekerjaan_ayah') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="telepon_ayah">No. Telepon Ayah*</label>
                                <input type="text" class="form-control" id="telepon_ayah" name="telepon_ayah" 
                                    placeholder="0821xxxxxxxx" 
                                    value="{{ old('telepon_ayah') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu*</label>
                                <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" 
                                    placeholder="Nama Lengkap Ibu Sesuai KTP/KK" 
                                    value="{{ old('nama_ibu') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_ibu">Pekerjaan Ibu*</label>
                                <input type="text" class="form-control" id="pekerjaan_ibu" name="pekerjaan_ibu" 
                                    value="{{ old('pekerjaan_ibu') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="telepon_ibu">No. Telepon Ibu*</label>
                                <input type="text" class="form-control" id="telepon_ibu" name="telepon_ibu" 
                                    placeholder="0821xxxxxxxx" 
                                    value="{{ old('telepon_ibu') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_wali">Nama Wali</label>
                                <input type="text" class="form-control" id="nama_wali" name="nama_wali" 
                                    placeholder="Nama Lengkap Wali Sesuai KTP/KK" 
                                    value="{{ old('nama_wali') }}">
                            </div>
                            <div class="form-group">
                                <label for="pekerjaan_wali">Pekerjaan Wali</label>
                                <input type="text" class="form-control" id="pekerjaan_wali" name="pekerjaan_wali"
                                    value="{{ old('pekerjaan_wali') }}">
                            </div>
                            <div class="form-group">
                                <label for="hubungan_wali">Hubungan Keluarga</label>
                                <input type="text" class="form-control" id="hubungan_wali" name="hubungan_wali" 
                                    placeholder=" "
                                    value="{{ old('hubungan_wali') }}">
                            </div>
                            <div class="form-group">
                                <label for="telepon_wali">No. Telepon Wali</label>
                                <input type="text" class="form-control" id="telepon_wali" name="telepon_wali" 
                                    placeholder="0821xxxxxxxx" 
                                    value="{{ old('telepon_wali') }}">
                            </div>
                        </div>
                    </div>
                    <br>

                    {{-- CARD 3: ASAL SEKOLAH --}}
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Data Asal Sekolah/Institusi</label>
                            <div class="form-group">
                                <label for="asal_sekolah">Nama Asal Sekolah SMP*</label>
                                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" 
                                    value="{{ old('asal_sekolah') }}" required>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label for="nisn">Nomor Induk Siswa Nasional (NISN)*</label>
                                        <input type="number" class="form-control" id="nisn" name="nisn" 
                                            value="{{ old('nisn') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    
                    {{-- CARD 4: UPLOAD --}}
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Unggah Dokumen Persyaratan</label>
                            
                            {{-- FILE 1: PDF --}}
                            <div class="form-group">
                                <label for="ijazah" class="d-block">
                                    Scan dan Unggah semua dokumen dibawah ini ke dalam 1 file pdf (.pdf | max. 10 mb)*
                                </label>
                                <ul class="dokumen-list">
                                    <li>Ijazah SD dan SMP</li>
                                    <li>SKHU SMP</li>
                                    <li>Kartu Golongan Darah</li>
                                    <li>Kartu Perlindungan Sosial (KPS)</li>
                                    <li>Kartu Indonesia Pintar (KIP)</li>
                                    <li>Kartu Keluarga Terbaru (Papua Selatan)</li>
                                    <li>Akte Kelahiran</li>
                                    <li>Kartu Peserta Ujian Sekolah SMP</li>
                                    <li>Surat Keterangan Lulus dari SMP</li>
                                </ul>
                                <input type="file" name="ijazah" class="dropify" data-max-file-size="10M" data-allowed-file-extensions="pdf" data-default-file="PDF"  data-height="140" />
                            </div>

                            {{-- FILE 2: FOTO --}}
                            <div class="form-group">
                                <label for="photo">Pas Foto Terbaru Hitam Putih Ukuran 3x4 (.jpg .png .jpeg | max. 3 mb)*</label>
                                <input type="file" name="photo" class="dropify" data-max-file-size="3M" data-allowed-file-extensions="jpeg png jpg tiff" data-default-file="IMG"  data-height="140" />
                            </div>
                        </div>
                    </div>
                    <br>

                    {{-- ALERT & TOMBOL --}}
                    <div class="alert alert-warning p-3" style="background-color: #FFF8E1; border-left: 5px solid #FFB300; border-radius: 8px;">
                        <label class="font-weight-bold mb-1 text-dark d-block">
                            Mohon Cek Kembali Data Anda
                        </label>
                        <label class="mb-0 text-dark d-block" style="font-weight: 400;">
                            - Bagian bertanda * wajib diisi.
                        </label>
                        <label class="mb-0 text-dark d-block" style="font-weight: 400;">
                            - Pastikan semua data sudah benar dan lengkap. Data yang telah dikirim tidak dapat diubah kembali.
                        </label>
                    </div>
                    <div class="mt-4 d-flex">
                        <button type="button" title="Kirim data pendaftaran"  id="submit_button"
                            onclick="send_form_regis()"
                            class="btn btn-success mr-2 mb-2 mb-md-0 text-white">
                            Daftar
                        </button>
                        <div class="spinner-border text-warning" id="spinner" style="display: none;" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        
    </div>
</div>
@endsection