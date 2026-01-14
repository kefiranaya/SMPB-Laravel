@extends('layouts.dashboard')

@section('title')
Jadwal Pendaftaran
@endsection

@section('jadwal')
active
@endsection

@section('css')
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
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h6 class="card-title">Perbarui Jadwal Pendaftaran</h6>
    </div>
</div>
<div class="row">
    <div class="col-12 col-lg-6 col-md-6 mb-2 order-2 order-lg-1 order-md-1">
        <div class="card">
            <div class="card-body">
                <form class="forms-sample" method="POST" action="{{ route('update_jadwal_pendaftaran') }}" enctype="multipart/form-data">
                    @csrf
                    {{-- Jika $data ada, kirim nama file lama (jika diperlukan untuk logika update di Controller) --}}
                    @if ($data)
                        <input type="hidden" name="old_file" value="{{ $data->file }}">
                    @endif
                    
                    <div class="form-group">
                        <label for="file">Upload Foto/Gambar (Optional | max. 5 mb)</label>
                        {{-- Set data-default-file hanya jika $data ada --}}
                        <input type="file" name="file" class="dropify" data-max-file-size="5M" data-allowed-file-extensions="png jpeg jpg tiff" 
                               @if ($data)
                                   data-default-file="{{ asset('assets/uploads/landing/'.$data->file) }}"
                               @else
                                   data-default-file="IMG"
                               @endif
                               data-height="140" />
                    </div>
                    <div class="mt-4 d-flex">
                        <button type="submit" id="submit_button"  class="btn btn-warning mr-2 mb-2 mb-md-0 text-white">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6 col-md-6 mb-2 order-1 order-lg-2 order-md-2">
        <div class="card">
            <div class="card-body">
                {{-- PERBAIKAN: Cek apakah $data ada sebelum mencoba mengakses properti .file --}}
                @if ($data)
                    <img src="{{ asset('assets/uploads/landing/'.$data->file) }}" width="100%" alt="Jadwal Pendaftaran">
                @else
                    <div class="alert alert-info text-center" role="alert">
                        Belum ada gambar jadwal yang diunggah.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection