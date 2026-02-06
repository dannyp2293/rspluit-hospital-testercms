@extends('layouts.base-adminpage')
@section('title', 'List Doctor')
@push('style-css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">
@endpush
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-9">
                        <h5>List Doctors</h5>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('doctors.create') }}" class="btn btn-success btn-sm text-white">Add</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-doctors" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Doctor Full Name</th>
                                <th>Legal Name</th>
                                <th>Medinfras Doctor Code</th>
                                <th>Order No</th>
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

@include('adminpage.doctor.component.modal.schedule.list')
@include('adminpage.doctor.component.modal.schedule.add')
@include('adminpage.doctor.component.modal.schedule.edit')
@endsection

@push('script-js')
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.19.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function () {
            $('#table-doctors').DataTable({
                processing: true,
                serverSide: true,
                order: [[0,'desc']],
                ajax: '{{ url()->current() }}',
                stateSave: true,
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'full_name' },
                    { data: 'legal_name' },
                    { data: 'medinfras_doctor_code' },
                    { data: 'order_no' },
                    { data: 'status' },
                    { data: 'action', name: 'action'}
                ]
            });
        });

        // Delete Data Doctor
        $(document).on('click', '.button-delete', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            Swal.fire({
                title: "Are you sure!",
                text: "Anda yakin ingin menghapus data ini?",
                icon: "error",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes!",
                cancelButtonText: "No",
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('doctors.destroy', ':id') }}".replace(':id', id),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            _method: 'DELETE'
                        },
                        success: function (data) {
                            $.get("{{ route('doctors.index') }}", function(data) {
                                window.location.href = "{{ route('doctors.index') }}";
                            });
                        },
                        error: function(xhr, status, error) {
                            console.log(xhr.responseText);
                            window.location.href = "{{ route('doctors.index') }}";
                        }
                    });
                }
            });
        });

        // Get / List Doctor Schedule
        $('body').on('click', '#btn-schedule', function () {
            let doctor_id = $(this).data('id');

            $.ajax({
                url: `/doctors/schedule/${doctor_id}`,
                type: "GET",
                cache: false,
                success: function(response) {
                    $('#schedule-doctor-table-body').empty();

                    // Ambil nama dokter dari response
                    let doctorName = response.doctor ? response.doctor.full_name : 'Tidak diketahui';
                    $('#doctorName').html(doctorName);

                    // Tampilkan data jadwal jika ada
                    $.each(response.data, function(index, value) {
                        $('#schedule-doctor-table-body').append(`
                            <tr>
                                <td>${index + 1}</td>
                                <td>${value.day_of_week}</td>
                                <td>${value.start_time.substring(0,5)} - ${value.end_time.substring(0,5)}</td>
                                <td>${value.medinfras_operational_time_code}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" id="btn-edit-schedule" data-id="${value.id}">Edit</button>
                                    <button class="btn btn-sm btn-danger" id="btn-delete-schedule" data-id="${value.id}">Delete</button>
                                </td>
                            </tr>
                        `);
                    });

                    // Set data untuk tombol tambah
                    $('#btn-add-schedule').attr({
                        'data-id': doctor_id,
                        'data-name': doctorName
                    });

                    // Tampilkan modal utama
                    $('#modal-doctor-schedule').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                    alert("Terjadi kesalahan saat mengambil data jadwal.");
                }
            });
        });

        // Add Doctor Schedule
        $('body').on('click', '#btn-add-schedule', function () {
            $('#modal-add-schedule').modal('show');
            $('#modal-doctor-schedule').modal('hide');

            // Reset form
            $('#form-add-schedule')[0].reset();

            $('#doctor_id').val($(this).data('id'));
            $('#doctor_name').html($(this).data('name'));
        });

        // Back to Doctor Schedule - From Add Schedule
        $('body').on('click', '#btn-back-from-add-schedule', function () {
            $('#modal-add-schedule').modal('hide');

             // Reset form
            $('#form-add-schedule')[0].reset();

            $('#modal-doctor-schedule').modal('show');
        });

        $('body').on('click', '#btn-delete-schedule', function (e) {
            e.preventDefault();

            let id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This schedule will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/doctors/schedule/delete/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire('Deleted!', response.message, 'success');

                            $('#modal-doctor-schedule').modal('hide');

                            $.get("{{ route('doctors.index') }}", function(data) {
                                window.location.href = "{{ route('doctors.index') }}";
                            });
                        },
                        error: function(xhr) {
                            Swal.fire('Error!', xhr.responseJSON.error.message, 'error');
                        }
                    });
                }
            });
        });

        // csrf-token untuk semua request dengan method POST, DELETE, PUT, PATCH
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Validasi Combo Box Hari
        $('#day_of_week').on('change', function () {
            let dayOfWeek = $(this).val();
            let startTime = $('#start_time').val();
            let endTime = $('#end_time').val();
            let location = $('#location').val();
            let orderNo = $('#order_no').val();
            let note = $('#note').val();

            if (dayOfWeek === '') {
                $('#day_of_week').parent().addClass('has-invalid');
                $('#error-day_of_week').html('Mohon pilih hari');
            } else {
                $('#day_of_week').parent().removeClass('has-invalid');
                $('#error-day_of_week').html('');
            }

            // Validasi form
            let isValid = validateForm(dayOfWeek, startTime, endTime, location, orderNo);

            if (isValid) {
                $('#btn-save-schedule').removeAttr('disabled');
            } else {
                $('#btn-save-schedule').attr('disabled', 'disabled');
            }
        });

        // Validasi real-time pada setiap field form pada proses simpan data
        $('#start_time, #end_time, #location, #order_no').on('input', function () {
            let startTime = $('#start_time').val();
            let endTime = $('#end_time').val();
            let location = $('#location').val();
            let orderNo = $('#order_no').val();
            let note = $('#note').val();

            // Validasi form
            let isValid = validateForm(startTime, endTime, location, orderNo);

            if (isValid) {
                $('#btn-save-schedule').removeAttr('disabled');
            } else {
                $('#btn-save-schedule').attr('disabled', 'disabled');
            }
        });

        // Fungsi validasi form simpan data
        function validateForm(dayOfWeek, startTime, endTime, location, orderNo) {
            let isValid = true;

            if (dayOfWeek === '') {
                isValid = false;
                $('#day_of_week').addClass('is-invalid');
                $('#error-day_of_week').html('Hari harus dipilih');
            } else {
                $('#day_of_week').removeClass('is-invalid');
                $('#error-day_of_week').html('');
            }

            if (startTime === '') {
                isValid = false;
                $('#start_time').addClass('is-invalid');
                $('#error-start_time').html('Jam mulai harus diisi');
            } else {
                $('#start_time').removeClass('is-invalid');
                $('#error-start_time').html('');
            }

            if (endTime === '') {
                isValid = false;
                $('#end_time').addClass('is-invalid');
                $('#error-end_time').html('Jam selesai harus diisi');
            } else {
                $('#end_time').removeClass('is-invalid');
                $('#error-end_time').html('');
            }

            if (location === '') {
                isValid = false;
                $('#location').addClass('is-invalid');
                $('#error-location').html('Lokasi harus diisi');
            } else {
                $('#location').removeClass('is-invalid');
                $('#error-location').html('');
            }

            if (orderNo === '') {
                isValid = false;
                $('#order_no').addClass('is-invalid');
                $('#error-order_no').html('Nomor urut harus diisi');
            } else {
                $('#order_no').removeClass('is-invalid');
                $('#error-order_no').html('');
            }

            if (note === '') {
                isValid = false;
                $('#note').addClass('is-invalid');
                $('#error-note').html('Catatan harus diisi');
            } else {
                $('#note').removeClass('is-invalid');
                $('#error-note').html('');
            }

            return isValid;
        }

        // Store / Save Function Doctor Schedule
        $('body').on('click', '#btn-save-schedule', function (e) {
            e.preventDefault();

            let doctorId = $('#doctor_id').val();
            let dayOfWeek = $('#day_of_week').val();
            let startTime = $('#start_time').val();
            let endTime = $('#end_time').val();
            let location = $('#location').val();
            let medinfrasOperationalTimeCode = $('#medinfras_operational_time_code').val();
            let orderNo = $('#order_no').val();
            let note = $('#note').val();
            let session = $('#session').val();
            let isOpenEnded = $('#is_open_ended').is(':checked') ? 1 : 0;
            let isActive = $('#is_active').is(':checked') ? 1 : 0;

             // Validasi form
            let isValid = validateForm(dayOfWeek, startTime, endTime, location, orderNo);

            if (isValid) {
                $.ajax({
                    url: "{{ route('doctors.storeSchedule') }}",
                    type: "POST",
                    data: {
                        doctor_id: doctorId,
                        day_of_week: dayOfWeek,
                        start_time: startTime,
                        end_time: endTime,
                        location: location,
                        medinfrasOperationalTimeCode: medinfrasOperationalTimeCode,
                        order_no: orderNo,
                        note: note,
                        session: session,
                        is_open_ended: isOpenEnded,
                        is_active: isActive
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Jadwal dokter sudah tersimpan!",
                            icon: "success"
                        });

                        // Tutup modal
                        $('#modal-add-schedule').modal('hide');

                        // Reset form
                        $('#form-add-schedule')[0].reset();

                        $.get("{{ route('doctors.index') }}", function(data) {
                            window.location.href = "{{ route('doctors.index') }}";
                        });
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr.responseText);
                        alert('Error:'+ error);
                    }
                });
            } else {
                Swal.fire({
                    title: "Gagal!",
                    text: "Mohon lengkapi form dengan benar!",
                    icon: "error"
                });
            }
        });

        // Validasi Combo Box hari
        $('#day_of_week').on('change', function () {
            let dayOfWeek = $(this).val();
            let startTime = $('#start_time').val();
            let endTime = $('#end_time').val();
            let location = $('#location').val();
            let orderNo = $('#order_no').val();
            let note = $('#note').val();

            if (dayOfWeek === '') {
                $('#day_of_week').parent().addClass('has-invalid');
                $('#error-day_of_week').html('Mohon pilih hari');
            } else {
                $('#day_of_week').parent().removeClass('has-invalid');
                $('#error-day_of_week').html('');
            }

            // Validasi form
            let isValid = validateForm(dayOfWeek, startTime, endTime, location, orderNo);

            if (isValid) {
                $('#btn-save-schedule').removeAttr('disabled');
            } else {
                $('#btn-save-schedule').attr('disabled', 'disabled');
            }
        });

        // Validasi real-time pada setiap field form pada proses simpan data
        $('.start_time, .end_time, .location, .order_no').on('input', function () {
            let startTime = $('.start_time').val();
            let endTime = $('.end_time').val();
            let location = $('.location').val();
            let orderNo = $('.order_no').val();

            // Validasi form
            let isValid = validateFormUpdate(startTime, endTime, location, orderNo);

            if (isValid) {
                $('#btn-update-schedule').removeAttr('disabled');
            } else {
                $('#btn-update-schedule').attr('disabled', 'disabled');
            }
        });

        // Fungsi validasi form simpan data
        function validateFormUpdate(dayOfWeek, startTime, endTime, location, orderNo) {
            let isValid = true;

            if (dayOfWeek === '') {
                isValid = false;
                $('.day_of_week').addClass('is-invalid');
                $('#error-edit-day_of_week').html('Hari harus dipilih');
            } else {
                $('.day_of_week').removeClass('is-invalid');
                $('#error-edit-day_of_week').html('');
            }

            if (startTime === '') {
                isValid = false;
                $('.start_time').addClass('is-invalid');
                $('#error-edit-start_time').html('Jam mulai harus diisi');
            } else {
                $('.start_time').removeClass('is-invalid');
                $('#error-edit-start_time').html('');
            }

            if (endTime === '') {
                isValid = false;
                $('.end_time').addClass('is-invalid');
                $('#error-edit-end_time').html('Jam selesai harus diisi');
            } else {
                $('.end_time').removeClass('is-invalid');
                $('#error-edit-end_time').html('');
            }

            if (location === '') {
                isValid = false;
                $('.location').addClass('is-invalid');
                $('#error-edit-location').html('Lokasi harus diisi');
            } else {
                $('.location').removeClass('is-invalid');
                $('#error-edit-location').html('');
            }

            if (orderNo === '') {
                isValid = false;
                $('.order_no').addClass('is-invalid');
                $('#error-edit-order_no').html('Nomor urut harus diisi');
            } else {
                $('.order_no').removeClass('is-invalid');
                $('#error-edit-order_no').html('');
            }

            if (note === '') {
                isValid = false;
                $('.note').addClass('is-invalid');
                $('#error-edit-note').html('Catatan harus diisi');
            } else {
                $('.note').removeClass('is-invalid');
                $('#error-edit-note').html('');
            }

            return isValid;
        }

        // Edit Doctor Schedule
        $('body').on('click', '#btn-edit-schedule', function () {
            let id = $(this).data('id');

            $.ajax({
                url: `/doctors/schedule/edit/${id}`,
                type: "GET",
                cache: false,
                success:function(response){
                    $('#name_doctor').html(response.data.doctor.full_name);

                    // Hide Modal List Doctor Schedule
                    $('#modal-doctor-schedule').modal('hide');

                    // Show Modal
                    $('#modal-edit-schedule-doctor').modal('show');

                    $('#day_of_week option[value="' + response.data.day_of_week + '"]').prop('selected', true);
                    $('.start_time').val(response.data.start_time);
                    $('.end_time').val(response.data.end_time);
                    $('.medinfras_operational_time_code').val(response.data.medinfras_operational_time_code);
                    $('.location').val(response.data.location);
                    $('.order_no').val(response.data.order_no);
                    $('.note').val(response.data.note);
                    $('.session').val(response.data.session);
                    $('.is_open_ended').prop('checked', response.data.is_open_ended);
                    $('.is_active').prop('checked', response.data.is_active);
                    $('.doctor_id').val(response.data.doctor_id);
                    $('.schedule_id').val(id)
                }
            });
        });

        $('body').on('click', '#btn-back-from-edit-schedule', function () {
            $('#modal-edit-schedule-doctor').modal('hide');

            $('#modal-doctor-schedule').modal('show');
        });

        // Fungsi update jadwal dokter
        $('body').on('click', '#btn-update-schedule', function (e) {
            e.preventDefault();

            let dayOfWeek = $('.day_of_week').val();
            let startTime = $('.start_time').val();
            let endTime = $('.end_time').val();
            let location = $('.location').val();
            let medinfrasOperationalTimeCode = $('.medinfras_operational_time_code').val();
            let orderNo = $('.order_no').val();
            let note = $('.note').val();
            let session = $('.session').val();
            let isOpenEnded = $('.is_open_ended').is(':checked') ? 1 : 0;
            let isActive = $('.is_active').is(':checked') ? 1 : 0;
            let scheduleId = $('.schedule_id').val();

            // Validasi form
            let isValid = validateFormUpdate(dayOfWeek, startTime, endTime, location, orderNo);

            if (isValid) {
                $.ajax({
                    url: "schedule/update/" + scheduleId,
                    type: "PATCH",
                    data: {
                        day_of_week: dayOfWeek,
                        start_time: startTime,
                        end_time: endTime,
                        medinfras_operational_time_code: medinfrasOperationalTimeCode,
                        location: location,
                        order_no: orderNo,
                        note: note,
                        session: session,
                        is_open_ended: isOpenEnded,
                        is_active: isActive
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Jadwal dokter sudah diubah!",
                            icon: "success"
                        });

                        // Tutup modal
                        $('#modal-edit-schedule-doctor').modal('hide');

                        // Reset form
                        $('#form-edit-schedule')[0].reset();

                        $.get("{{ route('doctors.index') }}", function(data) {
                            window.location.href = "{{ route('doctors.index') }}";
                        });
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr.responseText);
                        alert('Error:'+ error);
                    }
                });
            } else {
                Swal.fire({
                    title: "Gagal!",
                    text: "Mohon lengkapi form dengan benar!",
                    icon: "error"
                });
            }
        });

        $('#startTime').datetimepicker({
            format: 'HH:mm',
            useCurrent: false,
            showTodayButton: true,
            showClear: true,
            toolbarPlacement: 'top',
            sideBySide: true,
            icons: {
                time: "fa fa-clock-o",
                date: "fa fa-calendar",
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down",
                previous: "fa fa-chevron-left",
                next: "fa fa-chevron-right",
                today: "fa fa-clock-o",
                clear: "fa fa-trash-o"
            }
        });

        $('#endTime').datetimepicker({
            format: 'HH:mm',
            useCurrent: false,
            showTodayButton: true,
            showClear: true,
            toolbarPlacement: 'top',
            sideBySide: true,
            icons: {
                time: "fa fa-clock-o",
                date: "fa fa-calendar",
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down",
                previous: "fa fa-chevron-left",
                next: "fa fa-chevron-right",
                today: "fa fa-clock-o",
                clear: "fa fa-trash-o"
            }
        });

        $('#startTimeEdit').datetimepicker({
            format: 'HH:mm',
            useCurrent: false,
            showTodayButton: true,
            showClear: true,
            toolbarPlacement: 'top',
            sideBySide: true,
            icons: {
                time: "fa fa-clock-o",
                date: "fa fa-calendar",
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down",
                previous: "fa fa-chevron-left",
                next: "fa fa-chevron-right",
                today: "fa fa-clock-o",
                clear: "fa fa-trash-o"
            }
        });

        $('#endTimeEdit').datetimepicker({
            format: 'HH:mm',
            useCurrent: false,
            showTodayButton: true,
            showClear: true,
            toolbarPlacement: 'top',
            sideBySide: true,
            icons: {
                time: "fa fa-clock-o",
                date: "fa fa-calendar",
                up: "fa fa-arrow-up",
                down: "fa fa-arrow-down",
                previous: "fa fa-chevron-left",
                next: "fa fa-chevron-right",
                today: "fa fa-clock-o",
                clear: "fa fa-trash-o"
            }
        });

        $('#is_active').on('change', function(){
            this.value = this.checked ? 1 : 0;
        }).change();

        $('#is_open_ended').on('change', function(){
            this.value = this.checked ? 1 : 0;
        }).change();

        $('.is_activeEdit').on('change', function(){
            this.value = this.checked ? 1 : 0;
        }).change();

        $('.is_open_endedEdit').on('change', function(){
            this.value = this.checked ? 1 : 0;
        }).change();
    </script>
@endpush
