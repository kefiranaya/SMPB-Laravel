@extends('layouts.dashboard')

@section('title')
Daftar Peserta Lulus SPMB SMA YPPK Yos Sudarso Merauke
@endsection

@section('peserta_lolos_print')
active
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('../../../assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<style>
    .dt-buttons{
        float: left !important;
    }
    .dt-button{
        border-radius: 10px !important;
        background-color: rgba(5,163,74,.2) !important;
        background-image: none !important;
        border-color: rgba(5,163,74,0) !important;
        color: #05a34a !important;
    }
    .dt-button:hover{
        border-radius: 10px !important;
        background-color: rgba(4, 134, 60, 0.2) !important;
        background-image: none !important;
        border-color: rgba(5,163,74,0) !important;
        color: #05a34a !important;
    }
    .dt-button:active,.dt-button:focus{
        box-shadow: none !important;
    }
    .dataTables_processing {
    display: none !important;
    }
</style>
@endsection

@section('script')
<script src="{{ asset('../../../assets/js/data-table.js') }}"></script>
<script src="{{ asset('../../../assets/vendors/datatables.net/jquery.dataTables.js') }}"></script>
<script src="{{ asset('../../../assets/vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('../../../assets/js/data-table.js') }}"></script>

<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script>
    $('#data-table').DataTable({
        processing:true,
        serverSide:true,
        responsive: true,

        order:[[1,'ASC']],
        ajax: "{{ route('getDataPesertaLolos') }}",
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                exportOptions: {
                    // Opsi ini memastikan kolom tertentu yang di-render sebagai link
                    // akan diexport URL-nya, bukan teks HTML-nya.
                    format: {
                        body: function ( data, row, column, node ) {
                            // Cek jika data mengandung tag anchor <a>
                            if (typeof data === 'string' && data.indexOf('<a') > -1) {
                                // Menggunakan Regex untuk mengambil URL dari href="..."
                                var match = /href="([^"]*)"/.exec(data);
                                return match ? match[1] : data;
                            }
                            return data;
                        }
                    }
                }
            },
            {
                extend: 'csvHtml5',
                text: 'CSV',
                exportOptions: {
                    format: {
                        body: function ( data, row, column, node ) {
                            // LOGIKA SAMA: Kita ekstrak URL-nya saja untuk CSV
                            if (typeof data === 'string' && data.indexOf('<a') > -1) {
                                var match = /href="([^"]*)"/.exec(data);
                                return match ? match[1] : data;
                            }
                            return data;
                        }
                    }
                }
            }
        ],
        pageLength: 999999999,
        paging: true,
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'nama_lengkap', name: 'nama_lengkap'},
            {data: 'status', name: 'status'},
            {data: 'tempat_lahir', name: 'tempat_lahir'},
            {data: 'tanggal_lahir', name: 'tanggal_lahir'},
            {data: 'jenis_kelamin', name: 'jenis_kelamin'},
            {data: 'nisn', name: 'nisn'},
            {data: 'nik', name: 'nik'},
            {data: 'telepon', name: 'telepon'},
            {data: 'asal_sekolah', name: 'asal_sekolah'},
            {data: 'status_oap', name: 'status_oap'},

            {data: 'alamat', name: 'alamat'},
            {data: 'desa_kelurahan', name: 'desa_kelurahan'},
            {data: 'kecamatan', name: 'kecamatan'},

            {data: 'no_kk', name: 'no_kk'},
            {data: 'nama_ayah', name: 'nama_ayah'},
            {data: 'telepon_ayah', name: 'telepon_ayah'},
            {data: 'pekerjaan_ayah', name: 'pekerjaan_ayah'},
            {data: 'nama_ibu', name: 'nama_ibu'},
            {data: 'telepon_ibu', name: 'telepon_ibu'},
            {data: 'pekerjaan_ibu', name: 'pekerjaan_ibu'},
            {data: 'nama_wali', name: 'nama_wali'},
            {data: 'pekerjaan_wali', name: 'pekerjaan_wali'},
            {data: 'hubungan_wali', name: 'hubungan_wali'},
            {data: 'telepon_wali', name: 'telepon_wali'},
            {data: 'nomor_kss_kps', name: 'nomor_kss_kps'},
            {data: 'nomor_kip', name: 'nomor_kip'},

            {
                data: 'ijazah', 
                name: 'ijazah',
                render: function(data, type, row) {
                    if(data) {
                        var baseUrl = "{{ asset('assets/uploads/calon siswa') }}";
                        return '<a href="' + baseUrl + '/' + data + '" target="_blank">Lihat Dokumen Persyaratan</a>';
                    }
                    return '<span class="text-muted">Belum Upload</span>';
                }
            },
        ],
        columnDefs: [
            {
                targets: 0,
                className: 'table-stabilo',
            },
        ],
        language: {
            paginate: {
                previous: '<svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="15 18 9 12 15 6"></polyline></svg>',
                next:  '<svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="9 18 15 12 9 6"></polyline></svg>',
            },
        },
    });
    </script>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <h6 class="card-title">Data Laporan Peserta Lulus Seleksi</h6>
    </div>
</div>
<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="data-table" class="table display table-hover table-bordered w-100">
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Nama Lengkap</th>
                                <th>Status</th>

                                <th>Tempat Lahir</th>
                                <th>Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>NISN</th>
                                <th>NIK</th>
                                <th>Telepon</th>
                                <th>Asal Sekolah</th>
                                <th>Status OAP</th>

                                <th>Alamat</th>
                                <th>Desa/Kel.</th>
                                <th>Kec.</th>

                                <th>No. KK</th>
                                <th>Nama Ayah</th>
                                <th>No. Telp Ayah</th>
                                <th>Pekerjaan Ayah</th>
                                <th>Nama Ibu</th>
                                <th>No. Telp Ibu</th>
                                <th>Pekerjaan Ibu</th>
                                <th>Nama Wali</th>
                                <th>Pekerjaan Wali</th>
                                <th>Hubungan Wali</th>
                                <th>No. Telp Wali</th>
                                <th>No. KPS</th>
                                <th>No. KIP</th>



                                <th>Dokumen Persyaratan</th>

                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
