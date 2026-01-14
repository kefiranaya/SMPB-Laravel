@extends('layouts.dashboard')

@section('title')
Dashboard
@endsection
@section('css')
<style>
    table,td,tr,th,tbody,thead{
        font-size: 10px !important;
    }
    td,th{
        padding-top:5px !important;
        padding-bottom:5px !important;
    }
</style>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // --- CHART DOUGHNUT (OAP vs NON-OAP) ---
        const jalur = new Chart(
            document.getElementById('jalur'),{
                type: 'doughnut',
                data: {
                    datasets: [{
                        label: 'Data Calon Peserta Orang Asli Papua (OAP)',
                        data: [ 
                            {{ $chart['oap'] }},      // Data OAP (Merah)
                            {{ $chart['non_oap'] }}   // Data Non-OAP (Biru)
                        ],
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                        ],
                    }],
                    labels: [
                        'OAP',      // Label 1
                        'Non-OAP',  // Label 2
                    ]
                },
                options: {
                    title: {
                        display: true,
                        text: "Data Calon Peserta Orang Asli Papua(OAP)"
                    }
                }
            });
        const calon = new Chart(
            document.getElementById('calon'),{
                type: 'bar',
                data: {
                    datasets: [{
                        label: 'Jumlah peserta',
                        data: <?php echo json_encode($data['pendaftar']) ?>,
                        backgroundColor: [
                            'rgb(255, 205, 86)'
                        ],
                    }],
                    labels: <?php echo json_encode($data['hari']) ?>
                },
                options: {
                    title: {
                        display: true,
                        text: "Progres Harian SPMB"
                    }
                }
            });
    </script>
@endsection

@section('dashboard')
active
@endsection

@section('content')
<div class="col-12 mb-3">
    <h5>Selamat Datang, Admin</h5>
</div>
<div class="row mb-2">
    <div class="col-12 col-lg-5 col-md-5 order-2 order-lg-1 order-md-1">
        <div class="row">
            <div class="col-12">
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-7 col-lg-6 col-md-6 mb-2">
                                <p class="mb-3">Data Calon Peserta Orang Asli Papua (OAP)</p>
                                <table class="table table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <td>No.</td>
                                            <td>Variabel</td>
                                            <td>Jumlah</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1.</td>
                                            <td>OAP</td>
                                            <td>{{ $chart['oap'] }}</td>
                                        </tr>
                                        <tr>
                                            <td>2.</td>
                                            <td>Non-OAP</td>
                                            <td>{{ $chart['non_oap'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-5 col-lg-6 col-md-6">
                                <canvas id="jalur"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7 col-md-7 order-1 order-lg-2 order-md-2">
        <div class="row">
            <div class="col-4 col-lg-4 col-md-4">
                <div class="alert alert-primary" role="alert" style="font-size: 12px !important;text-align:center">
                    Total Pendaftar: <br> <b style="font-size: 20px !important">{{ $chart['total_pendaftar'] }} Calon</b>
                </div>
            </div>
            <div class="col-4 col-lg-4 col-md-4">
                <div class="alert alert-success" role="alert" style="font-size: 12px !important;text-align:center">
                    Lulus: <br> <b style="font-size: 20px !important"><a href="{{ route('peserta_lolos') }}" class="alert-link">{{ $chart['lulus'] }}</a> Peserta</b>
                </div>
            </div>
            <div class="col-4 col-lg-4 col-md-4">
                <div class="alert alert-danger" role="alert" style="font-size: 12px !important;text-align:center">
                    Tidak: <br> <b style="font-size: 20px !important"><a href="{{ route('peserta_reject') }}" class="alert-link">{{ $chart['tidak_lulus'] }}</a> Peserta</b>
                </div>
            </div>
        </div>
        <div class="card mb-2">
            <div class="card-body">
                <p class="mb-3">Jumlah Peserta Pendaftar harian ({{ date('M').'/'.date('Y') }})</p>
                <canvas id="calon"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

