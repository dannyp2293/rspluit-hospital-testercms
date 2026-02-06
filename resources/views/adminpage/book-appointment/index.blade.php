@extends('layouts.base-adminpage')
@section('title', 'List Book Appointment')
@push('style-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">
    <style>
        td.details-control {
            cursor: pointer;
        }

        tr.shown td.details-control::before {
            content: "-";
            font-weight: bold;
            margin-right: 5px;
        }

        td.details-control::before {
            content: "+";
            font-weight: bold;
            margin-right: 5px;
        }

        td.nowrap, th.nowrap {
            white-space: nowrap !important;
        }
    </style>
@endpush
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <div class="card-header">
                List Book Appointment
                <!-- Filter Range Tanggal -->
                <div class="float-right mt-2">
                    <div class="form-inline">
                        <input type="text" id="from_date" class="form-control mr-2 mb-2" placeholder="From Date">
                        <input type="text" id="to_date" class="form-control mr-2 mb-2" placeholder="To Date">
                        <button type="button" class="btn btn-primary btn-sm mb-2" id="filter">Filter</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-doctor-appointments" style="width:100%">
                        <thead>
                            <tr>
                                <th></th> <!-- Expand -->
                                <th>No</th>
                                <th>MedicalNo</th>
                                <th>Patient Name</th>
                                <th>Doctor</th>
                                <th>Visit Date</th>
                                <th>Appointment Number</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('script-js')
<script src="{{ asset('assets/frontpage/js/sweetalert2@11.js') }}"></script>
<script>
    $(document).ready(function () {
        $(function() {
            $('#from_date, #to_date').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });
        });

            // Inisialisasi Bootstrap Tooltip
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        var table = $('#table-doctor-appointments').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: function(data, callback, settings) {
                var url = '{{ url()->current() }}';
                data.from_date = $('#from_date').val();
                data.to_date = $('#to_date').val();
                $.ajax({ url: url, data: data, success: function(response) {
                    callback({
                        draw: settings.iDraw,
                        recordsTotal: response.recordsTotal,
                        recordsFiltered: response.recordsFiltered,
                        data: response.data
                    });
                }});
            },
            columns: [
                { data: null, className: 'details-control', orderable: false, searchable: false, defaultContent: '' },
                { data: 'id' },
                { data: 'medicalno' },
                { data: 'patient_name' },
                { data: 'doctor_name' },
                { data: 'visit_date', className: 'nowrap' },
                { data: 'medinfras_appointment_no' },
                { data: 'status' },
                { data: 'action', orderable: false, searchable: false }
            ],
        });

        // Row Details Formatter
        function format(d) {
            return `
                <table class="table table-sm">
                    <tr><td><strong>NIK</strong></td><td>${d.details.nik || '-'}</td></tr>
                    <tr><td><strong>No HP</strong></td><td>${d.details.phone_number || '-'}</td></tr>
                    <tr><td><strong>Email</strong></td><td>${d.details.email || '-'}</td></tr>
                    <tr><td><strong>Birth Date</strong></td><td>${d.details.birth_date || '-'}</td></tr>
                    <tr><td><strong>MRN</strong></td><td>${d.details.mrn || '-'}</td></tr>
                    <tr><td><strong>Created At</strong></td><td>${d.details.created_at || '-'}</td></tr>
                    <tr><td><strong>Visit Hour</strong></td><td>${d.details.visit_hour || '-'}</td></tr>
                    <tr><td><strong>Payer Type</strong></td><td>${d.details.payer_type || '-'}</td></tr>
                </table>
            `;
        }

        // Toggle Row Details
        $('#table-doctor-appointments tbody').on('click', 'td.details-control', function() {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                row.child(format(row.data())).show();
                tr.addClass('shown');
            }
        });
    });

    // Update status function
    $(document).on('click', '.update-status', function (e) {
        e.preventDefault();

        const id = $(this).data('id');
        const status = $(this).data('status');
        const label = $(this).text();

        Swal.fire({
            title: 'Update Status?',
            text: `Apakah kamu yakin ingin mengubah status ke "${label}"?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, ubah',
            cancelButtonText: 'Batal'
        }).then((result) => {
            // Pastikan hasilnya dari klik tombol "Ya, ubah"
            if (result.value) {
                $.ajax({
                    url: '/book-appointments/' + id + '/update-status',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: status
                    },
                    success: function () {
                        $('#table-doctor-appointments').DataTable().ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Status berhasil diubah',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal mengubah status',
                            text: 'Silakan coba lagi nanti.'
                        });
                    }
                });
            } else if (result.dismiss === 'cancel') {
                console.log('Aksi dibatalkan oleh pengguna.');
            }
        }).catch((error) => {
            console.error('SweetAlert error:', error);
        });
    });

    // Delete
    $(document).on('click', '.button-delete', function (e) {
        e.preventDefault();
        var id = $(this).data('id');
        var url = "{{ route('book-appointments.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: "Are you sure!",
            text: "Anda yakin ingin menghapus data ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "No",
        }).then((result) => {
            console.log(result); // ← debug ini
            if (result.value) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: res.message
                        });
                        $('#table-doctor-appointments').DataTable().ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: xhr.responseJSON?.message || 'Something went wrong!'
                        });
                    }
                });
            }
        });
    });

    // Send Appointment to Medinfras API Appointment Exist Patient
    $(document).on('click', '.send-appointment', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        let app_no = $(this).data('medinfras_appointment_no');
        if(app_no != ""){
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Sudah Ada Nomor Appointment Untuk Pasien Ini!'
            });
        }
        else
        {
            Swal.fire({
                title: 'Kirim ke Medinfras?',
                text: "Apakah Anda yakin ingin mengirim appointment ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log('masuk isConfirmed');

                    // Show loading state
                    Swal.fire({
                        title: 'Sedang diproses...',
                        text: 'Silakan tunggu.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: '{{ route('medinfras.sendMedinfrasAppointment') }}',
                        method: 'POST',
                        data: { id: id },
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log('AJAX success:', response);

                            // Cek status response
                            if (response.status === 'success' && response.appointment_no) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Berhasil dikirim ke Medinfras! AppointmentNo: ' + response.appointment_no
                                });
                            } else {
                                // Jika status bukan success atau appointment_no tidak ada
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: response.message || 'Gagal mendapatkan AppointmentNo dari Medinfras.'
                                });
                            }

                            // Reload datatable setelah success atau error
                            $('#table-doctor-appointments').DataTable().ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            console.log('AJAX error:', xhr.responseText);

                            let errorMsg = 'Terjadi kesalahan saat mengirim.';
                            if (xhr.responseJSON?.errors) {
                                errorMsg = Object.values(xhr.responseJSON.errors).flat().join('\n');
                            } else if (xhr.responseJSON?.message) {
                                errorMsg = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: errorMsg
                            });
                        }
                    });
                }
            });
        }
    });
</script>
@endpush
