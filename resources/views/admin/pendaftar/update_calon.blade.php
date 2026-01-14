@extends('layouts.dashboard')

@section('title')
Perbarui Biodata Peserta
@endsection


@section('css')
<link rel="stylesheet" href="{{ asset('../../../assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset('../../../assets/css/other/dropify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" />
<link rel="stylesheet" href="{{ asset('../../../assets/css/other/dropify.min.css') }}">
<style>
    .null_data{border:2px solid red !important;}
    .datepicker{ border-radius: 10px !important; }
    .datepicker:active, .datepicker:focus {border-color: #ff9c22 !important}
</style>
@endsection

@section('script')
    <script src="{{ asset('../../../assets/js/dropify.min.js') }}"></script>
    <script src="{{ asset('/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker.js') }}"></script>
    <script>
        $('.datepicker').datepicker();
        $('.dropify').dropify({
            messages: {
                default: 'Drag or upload your file here',
                replace: 'Drag or upload your file here',
                remove:  'Remove',
                error:   'Error, Check your image properties'
            },
        });
    </script>
@endsection

@section('content')
<form id="form_pendaftaran_siswa" method="POST" action="{{ route('update_calon',['id'=>$data->id_siswa]) }}" enctype="multipart/form-data">
    @csrf
    <div class="row mb-3">
        <div class="col-6">
            <h6 class="card-title">
                Perbarui Biodata Peserta
                <i data-feather="chevron-right" class="btn-icon-prepend mb-1" width="13" stroke-width="2" height="13"></i>
                <span class="text-orange">{{ $data->nama_lengkap }}</span>
            </h6>
        </div>
        <div class="col-6">
            <button type="submit" title="Perbarui Data Calon"  id="submit_button"
                class="btn btn-warning mr-2 mb-2 mb-md-0 text-white float-right">
                Simpan
            </button>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="font-wight-bold">Identitas Diri</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="form-group">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" class="form-control {{ $data->nama_lengkap == null ? 'null_data' : '' }}" id="name" value="{{ $data->nama_lengkap }}"  name="nama_lengkap" placeholder="nama lengkap sesuai ijazah SD/MTs" >
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="tempat_lahir">Tempat Lahir</label>
                                        <input type="text" class="form-control {{ $data->tempat_lahir == null ? 'null_data' : '' }}" id="tempat_lahir" value="{{ $data->tempat_lahir }}" name="tempat_lahir" placeholder="Kota/Kabupten" >
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_lahir">Tanggal Lahir (bulan/tanggal/tahun)</label>
                                        <div class="input-group date datepicker">
                                            <input type="text" name="tanggal_lahir" {{ $data->tanggal_lahir == null ? 'null_data' : '' }} id="tanggal_lahir"  value="{{ date('m/d/Y', strtotime($data->tanggal_lahir)) }}" class="form-control" placeholder="mm/dd/yyyy" />
                                            <span class="input-group-addon"><i data-feather="calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select class="form-control  {{ $data->jenis_kelamin == null ? 'null_data' : '' }}" name="jenis_kelamin" style="border-radius: 10px" data-width="100%">
                                    <option value="L" {{ $data->jenis_kelamin == "L" ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $data->jenis_kelamin == "P" ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="nik">NIK</label>
                                        <input type="number" class="form-control {{ $data->nik == null ? 'null_data' : '' }}" id="nik"  value="{{ $data->nik }}"  name="nik" placeholder="Nomor Induk Kependudukan" >
                                    </div>
                                </div>
                            </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="telepon">Telepon/WA (Aktif)</label>
                                        <input type="text" class="form-control" {{ $data->telepon == null ? 'null_data' : '' }} id="telepon" name="telepon" value="{{ $data->telepon }}" placeholder="0821 xxxx xxxx" >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="asal_sekolah">Nama asal Sekolah</label>
                                        <input type="text" class="form-control {{ $data->asal_sekolah == null ? 'null_data' : '' }}" id="asal_sekolah" name="asal_sekolah" value="{{ $data->asal_sekolah }}" placeholder="nama sekolah" >
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="nisn">NISN</label>
                                        <input type="number" class="form-control {{ $data->nisn == null ? 'null_data' : '' }}" id="nisn"  value="{{ $data->nisn }}"  name="nisn" placeholder="Nomor Induk Siswa Nasional" >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="font-wight-bold">Informasi Tempat Tinggal Siswa Sekarang</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="form-group">
                                <label for="alamat">Alamat Sekarang</label>
                                <textarea name="alamat" class="form-control {{ $data->alamat == null ? 'null_data' : '' }} " id="alamat" rows="7" placeholder="alamat lengkap sesuai ktp" >{{ $data->alamat }}</textarea>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="desa_kelurahan">Desa/Kelurahan</label>
                                        <input type="text" class="form-control {{ $data->desa_kelurahan == null ? 'null_data' : '' }}" id="desa_kelurahan" value="{{ $data->desa_kelurahan }}"  name="desa_kelurahan" placeholder="Desa/Kelurahan" >
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="kecamatan">Kecamatan</label>
                                        <input type="text" class="form-control {{ $data->kecamatan == null ? 'null_data' : '' }}" id="kecamatan" value="{{ $data->kecamatan }}"  name="kecamatan" placeholder="Kecamatan" >
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="font-wight-bold">Informasi Orang Tua Kandung/Wali</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="form-group">
                                <label for="no_kk">No. Kartu Keluarga (KK)</label>
                                <input type="number" class="form-control {{ $data->no_kk == null ? 'null_data' : '' }}" id="no_kk" name="no_kk"  value="{{ $data->no_kk }}" placeholder="nomor kartu keluarga" >
                            </div>
                        </div>
                        <br>
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="form-group">
                                <label for="nama_ayah">Nama Ayah</label>
                                <input type="text" class="form-control {{ $data->nama_ayah == null ? 'null_data' : '' }}" id="nama_ayah" name="nama_ayah" value="{{ $data->nama_ayah }}" placeholder="nama lengkap ayah sesuai ktp/kk" >
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="telepon_ayah">Telepon/WA (Aktif)</label>
                                        <input type="text" class="form-control" {{ $data->telepon_ayah == null ? 'null_data' : '' }} id="telepon_ayah" name="telepon_ayah" value="{{ $data->telepon_ayah }}" placeholder="0821 xxxx xxxx" >
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
                                        <input type="text" class="form-control {{ $data->pekerjaan_ayah == null ? 'null_data' : '' }}" id="pekerjaan_ayah" value="{{ $data->pekerjaan_ayah }}" name="pekerjaan_ayah" placeholder="pekerjaan ayah" >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu</label>
                                <input type="text" class="form-control {{ $data->nama_ibu == null ? 'null_data' : '' }}" id="nama_ibu" name="nama_ibu" value="{{ $data->nama_ibu }}" placeholder="nama lengkap ibu sesuai ktp/kk" >
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="telepon_ibu">Telepon/WA (Aktif)</label>
                                        <input type="text" class="form-control" {{ $data->telepon_ibu == null ? 'null_data' : '' }} id="telepon_ibu" name="telepon_ibu" value="{{ $data->telepon_ibu }}" placeholder="0821 xxxx xxxx" >
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
                                        <input type="text" class="form-control {{ $data->pekerjaan_ibu == null ? 'null_data' : '' }}" id="pekerjaan_ibu" value="{{ $data->pekerjaan_ibu }}" name="pekerjaan_ibu" placeholder="pekerjaan Ibu" >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="form-group">
                                <label for="nomor_kss_kps">Nomor KSS/KPS</label>
                                <input type="text" class="form-control {{ $data->nomor_kss_kps == null ? 'null_data' : '' }}" id="nomor_kss_kps" value="{{ $data->nomor_kss_kps }}"  name="nomor_kss_kps" placeholder="Nomor KSS/KPS" >
                            </div>
                        </div>
                    
                        <div class="col-12 col-lg-6 col-md-6 mb-3">
                            <div class="form-group">
                                <label for="nomor_kip">Nomor Kartu Indonesia Pintar (KIP)</label>
                                <input type="text" class="form-control {{ $data->nomor_kip == null ? 'null_data' : '' }}" id="nomor_kip" value="{{ $data->nomor_kip }}"  name="nomor_kip" placeholder="Nomor Kartu Indonesia Pintar (KIP)" >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
    </div>
</form>
@endsection
