@extends('layouts.base-adminpage')
@section('title', 'List Doctor')
@push('style-css')
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />

@endpush
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-9">
                        <h5>List Doctor Leaves</h5>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('doctor-leaves.create') }}" class="btn btn-success btn-sm text-white">Add</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-doctor-leaves" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Doctor Full Name</th>
                                <th>Start Date</th>
                                <th>End Date</th>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#table-doctor-leaves').DataTable({
                processing: true,
                serverSide: true,
                order: [[0,'desc']],
                ajax: '{{ url()->current() }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'doctor_name' },
                    { data: 'start_date' },
                    { data: 'end_date' },
                    { data: 'status' },
                    { data: 'action', name: 'action'}
                ]
            });
        });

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
                        url: "{{ route('doctor-leaves.destroy', ':id') }}".replace(':id', id),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            _method: 'DELETE'
                        },
                        success: function (data) {
                            $.get("{{ route('doctor-leaves.index') }}", function(data) {
                                window.location.href = "{{ route('doctor-leaves.index') }}";
                            });
                        },
                        error: function(xhr, status, error) {
                            console.log(xhr.responseText);
                            window.location.href = "{{ route('doctor-leaves.index') }}";
                        }
                    });
                }
            });
        });
    </script>
@endpush
