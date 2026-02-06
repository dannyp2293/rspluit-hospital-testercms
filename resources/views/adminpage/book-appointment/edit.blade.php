@extends('layouts.base-adminpage')
@section('title', 'Edit Doctor Appointment')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')
    <div class="card">
        <h5 class="card-header">Edit Doctor Appointment</h5>
        <form action="{{ route('book-appointments.update', $doctorAppointment->id) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="form-group">
                    <label for="medicalno">Medical No</label>
                    <input type="text" class="form-control" id="medicalno" name="medicalno"
                        value="{{ old('medicalno', $doctorAppointment->medicalno) }}" readonly>
                </div>
                <div class="form-group">
                    <label for="Doctor_id">Doctor</label>
                    <select name="doctor_id" id="doctor_id" class="form-control">
                        <option value="">-- Select Doctor --</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}"
                                {{ $doctor->id == $doctorAppointment->doctor_id ? 'selected' : '' }}
                                {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->full_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('doctor_id')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="patient_name">Patient Name</label>
                    <input type="text" name="patient_name" class="form-control" id="patient_name"
                        placeholder="Patient Name" value="{{ old('patient_name', $doctorAppointment->patient_name) }}">
                    @error('patient_name')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="nik">NIK</label>
                        <input type="text" name="nik" class="form-control" id="nik"
                            placeholder="NIK" value="{{ old('nik', $doctorAppointment->nik) }}">
                        @error('nik')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="birth_date">Birth Date</label>
                        <div class="input-group">
                            <input type="text" name="birth_date" class="form-control" id="birth_date"
                                placeholder="Birth Date" value="{{ old('birth_date', $doctorAppointment->birth_date) }}">
                            <div class="input-group-append">
                                <button class="btn btn-info" type="button" id="getMedicalNoBtn">Get Medical No</button>
                            </div>
                        </div>
                        @error('birth_date')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" name="email" class="form-control" id="email"
                        placeholder="Email" value="{{ old('email', $doctorAppointment->email) }}">
                    @error('email')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="visit_date">Tanggal Kunjungan</label>
                        <div class="input-group">
                            <input type="text" name="visit_date" class="form-control" id="visit_date"
                                placeholder="Visit Date" value="{{ old('visit_date', $doctorAppointment->visit_date) }}">
                        </div>
                        @error('visit_date')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="form-group position-relative mb-25">
                            <label for="hour" class="form-label">Jam <span class="text-danger">*</span></label>
                            <select name="hour" id="hour" class="form-control">
                                <option value="">-- Pilih Jam --</option>
                                @if ($doctorAppointment->visit_hour && $doctorAppointment->doctor_schedule_id)
                                    @php
                                        $value = json_encode([
                                            'label' => $doctorAppointment->visit_hour,
                                            'schedule_id' => $doctorAppointment->doctor_schedule_id
                                        ]);
                                    @endphp
                                    <option value='{{ $value }}' selected>{{ $doctorAppointment->visit_hour }}</option>
                                @endif
                            </select>

                             @error('hour')
                                <div class="text-danger"><small>{{ $message }}</small></div>
                            @enderror
                            <span class="text-danger error-hour"></span>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="doctor_schedule_id" id="doctor_schedule_id" value="{{ old('doctor_schedule_id', $doctorAppointment->doctor_schedule_id) }}">
            </div>
            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('book-appointments.index') }}" class="btn btn-success text-white">Back</a>
            </div>
        </form>
    </div>
</section>
@endsection

@push('script-js')
<script>

    let availableDates = [];
    let leaveDates = [];
    let minDate = new Date();
    minDate.setDate(minDate.getDate() - 7);  // Mundur 7 hari

    function fetchAvailableAndLeaveDates(doctorId) {
        $.ajax({
            url: "{{ url('/appointment/get-available-and-leave-dates') }}",
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                doctor_id: doctorId
            },
            success: function (response) {
                availableDates = response.availableDates; // contoh: ['2025-05-30', '2025-05-31']
                leaveDates = response.leaveDates;         // contoh: ['2025-06-01']
                updateVisitDatepicker();
            }
        });
    }

    function updateVisitDatepicker() {
        let allowed = availableDates.filter(date => !leaveDates.includes(date));
        console.log(allowed);

        $('#visit_date').datepicker('destroy').datepicker({
            format: 'yyyy-mm-dd',
            startDate: minDate,
            autoclose: true,
            todayHighlight: true,
            beforeShowDay: function (date) {
                const d = date.getFullYear() + '-' +
                            String(date.getMonth() + 1).padStart(2, '0') + '-' +
                            String(date.getDate()).padStart(2, '0');

                if (allowed.includes(d)) {
                    return {
                        enabled: true,
                        classes: 'text-success',
                        tooltip: 'Tersedia'
                    };
                } else {
                    return {
                        enabled: false,
                        classes: 'text-muted',
                        tooltip: 'Tidak tersedia'
                    };
                }
            }
        });
    }

    $(function () {
        // Inisialisasi Select2 untuk Dokter
        $('#doctor_id').select2();

        // Inisialisasi Datepicker untuk Tanggal Lahir
        $('#birth_date').datepicker({
            format: 'yyyy-mm-dd',
            orientation: "top auto",
            autoclose: true,
            todayHighlight: true
        });

        $('#birth_date').on('input change', function () {
            var inputDate = $(this).val();
            // Validasi sederhana format tanggal
            if (/^\d{4}-\d{2}-\d{2}$/.test(inputDate)) {
                $('#birth_date').datepicker('update', inputDate);
            }
        });

        // Event: Saat tombol Get Medical No diklik
        $('#getMedicalNoBtn').on('click', function () {
            const nik = $('#nik').val();
            const birthDate = $('#birth_date').val();

            if (!nik || !birthDate) return alert('Isi NIK dan Tanggal Lahir terlebih dahulu.');

            $.ajax({
                url: '{{ route("book-appointments.get-medicalno") }}',
                type: 'POST',
                data: {
                    nik: nik,
                    birth_date: birthDate,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        $('#medicalno').val(response.medicalno);
                    } else {
                        alert('Data tidak ditemukan.');
                    }
                },
                error: function () {
                    alert('Gagal mengambil data. Coba lagi nanti.');
                }
            });
        });

        // Event: Saat jam dipilih
        $('#hour').on('change', function () {
            const selected = $(this).val();
            if (selected) {
                try {
                    const data = JSON.parse(selected);
                    $('#doctor_schedule_id').val(data.schedule_id);
                } catch (e) {
                    $('#doctor_schedule_id').val('');
                    console.error('Gagal parse jam:', e);
                }
            } else {
                $('#doctor_schedule_id').val('');
            }
        });



        $('#visit_date').datepicker({
            format: "yyyy-mm-dd",            // Bootstrap Datepicker pakai "format", bukan "dateFormat"
            startDate: minDate,           // Sama seperti minDate: 0
            autoclose: true,
            todayHighlight: true
        });

        $('#visit_date').on('input change', function () {
            var inputDate = $(this).val();
            // Validasi sederhana format tanggal
            if (/^\d{4}-\d{2}-\d{2}$/.test(inputDate)) {
                $('#visit_date').datepicker('update', inputDate);
            }
        });

        $("#doctor_id").change(function() {
            var doctorId = $(this).val();
            if (doctorId) {
                // fetchAvailableDates(doctorId);
                fetchAvailableAndLeaveDates(doctorId);
            }
        });

        const initialDoctorId = $('#doctor_id').val();
        const initialVisitDate = $('#visit_date').val();
        if (initialDoctorId) {
            fetchAvailableAndLeaveDates(initialDoctorId);

            if (initialVisitDate) {
                // set timeout agar datepicker sudah aktif
                setTimeout(() => {
                    $('#visit_date').datepicker('setDate', initialVisitDate);
                    $('#visit_date').val(initialVisitDate);

                    $.ajax({
                        url: "{{ url('/appointment/check/available/times') }}",
                        type: "POST",
                        data: {
                            _token: '{{ csrf_token() }}',
                            doctor_id: initialDoctorId,
                            visit_date: initialVisitDate
                        },
                        success: function (response) {
                            if (response.available) {
                                $('#hour').empty().append('<option value="">-- Pilih Jam --</option>');
                                $.each(response.times, function (index, item) {
                                    const value = JSON.stringify({
                                        label: item.label,
                                        schedule_id: item.schedule_id
                                    });
                                    const isSelected = item.schedule_id == '{{ $doctorAppointment->doctor_schedule_id }}' ? 'selected' : '';
                                    $('#hour').append(`<option value='${value}' ${isSelected}>${item.label}</option>`);
                                });

                                $('#doctor_schedule_id').val('{{ $doctorAppointment->doctor_schedule_id }}');
                            }
                        }
                    });
                }, 300);
            }
        }

        // Event saat tanggal dipilih manual oleh user
        $('#visit_date').datepicker().on('changeDate', function () {
            const doctorId = $('#doctor_id').val();
            const selectedDate = $('#visit_date').val();

            if (!doctorId) {
                alert('Pilih dokter terlebih dahulu');
                return;
            }

            $.ajax({
                url: "{{ url('/appointment/check/available/times') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    doctor_id: doctorId,
                    visit_date: selectedDate
                },
                success: function (response) {
                    if (response.available) {
                        $('#hour').empty().append('<option value="">-- Pilih Jam --</option>');
                        $.each(response.times, function (index, item) {
                            const value = JSON.stringify({
                                label: item.label,
                                schedule_id: item.schedule_id
                            });
                            $('#hour').append(`<option value='${value}'>${item.label}</option>`);
                        });
                    } else {
                        alert(response.message);
                    }
                }
            });
        });
    });

</script>
@endpush

