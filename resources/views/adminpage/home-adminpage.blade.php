@extends('layouts.base-adminpage')
@section('title', 'Dashboard')

@section('content')
    <header class="page-header">
        <div class="d-flex align-items-center">
            <div class="mr-auto">
                <h1>Dashboard</h1>
            </div>
        </div>
    </header>

    @role('superadmin')
        <div class="container">
            <!-- Filter -->
            <div class="card mt-4">
                <div class="card-header fw-bold">
                    Filter Data Appointment
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
                        <div class="col-md-3">
                            <input type="text" name="from_date" class="form-control datepicker" placeholder="Dari Tanggal" value="{{ $from }}" autocomplete="off">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="to_date" class="form-control datepicker" placeholder="Sampai Tanggal" value="{{ $to }}" autocomplete="off">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                            <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Row 1: Appointment per Bulan (Full width) -->
            <div class="card mt-4">
                <div class="card-header fw-bold">Data Appointment per Bulan</div>
                <div class="card-body">
                    <canvas id="appointmentChart" height="100"></canvas>
                </div>
            </div>

            <!-- Row 2: Grid 2 kolom -->
            <div class="row mt-4">
                <div class="col-md-6 mb-4">
                    <!-- Chart 2: Top 10 Dokter -->
                    <div class="card">
                        <div class="card-header fw-bold">Top 10 Dokter by Appointment</div>
                        <div class="card-body">
                            <canvas id="doctorChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <!-- Chart 3: Top 10 Medical Specialty -->
                    <div class="card">
                        <div class="card-header fw-bold">Top 10 Medical Specialty by Appointment</div>
                        <div class="card-body">
                            <canvas id="specialtyChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endrole
@endsection

@push('script-js')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Bootstrap Datepicker -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.datepicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });
        });

        // Chart 1: Appointment per Bulan
        const labels = @json($labels);
        const data = @json($data);

        const ctx = document.getElementById('appointmentChart').getContext('2d');
        const appointmentChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Appointment',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Chart 2: Top 10 Dokter
        const doctorLabels = @json($doctorLabels);
        const doctorData = @json($doctorData);

        const ctxDoctor = document.getElementById('doctorChart').getContext('2d');
        const doctorChart = new Chart(ctxDoctor, {
            type: 'bar',
            data: {
                labels: doctorLabels,
                datasets: [{
                    label: 'Total Appointment',
                    data: doctorData,
                    backgroundColor: 'rgba(153, 102, 255, 0.7)',
                    borderColor: 'rgba(153, 102, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Chart 3: Top 10 Medical Specialty
        const specialtyLabels = @json($specialtyLabels);
        const specialtyData = @json($specialtyData);

        const ctxSpecialty = document.getElementById('specialtyChart').getContext('2d');
        const specialtyChart = new Chart(ctxSpecialty, {
            type: 'bar',
            data: {
                labels: specialtyLabels,
                datasets: [{
                    label: 'Total Appointment',
                    data: specialtyData,
                    backgroundColor: 'rgba(255, 159, 64, 0.7)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
@endpush
