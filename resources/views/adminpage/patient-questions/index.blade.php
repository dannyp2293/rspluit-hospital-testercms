@extends('layouts.base-adminpage')

@section('title', 'List Patient Questions')

@section('content')
<section class="page-content container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0 text-white">📋 List Patient Questions</h5>
        </div>

        <div class="card-body">
            <table id="questionsTable" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center"><input type="checkbox" id="select-all"></th>
                        <th class="text-center">No</th>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Questions</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Allow by Admin</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</section>
@endsection

@push('script-js')
<script src="{{ asset('assets/adminpage/js/sweetalert2@11.js') }}"></script>
<script>
$(document).ready(function() {
    var table = $('#questionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('patient-questions.data') }}",
        order: [[1, 'desc']],
        columnDefs: [
            { className: "text-center", targets: [0,1,6,7,8] }
        ],
        columns: [
            { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'patient_name', name: 'patient_name' },
            { data: 'patient_email', name: 'patient_email' },
            { data: 'patient_phone_no', name: 'patient_phone_no' },
            { data: 'question_text', name: 'question_text' },
            { data: 'created_at', name: 'created_at' },
            { data: 'allow_by_admin', name: 'allow_by_admin', orderable: false, searchable: false },
            { data: 'status', name: 'status', orderable: false, searchable: false }
        ]
    });

    // Select All (bulk update)
    $(document).on('change', '#select-all', function() {
        let checked = $(this).prop('checked') ? 1 : 0;
        let ids = [];

        $('.update-checkbox[data-field="questions"]').each(function() {
            $(this).prop('checked', checked);
            ids.push($(this).data('id'));
        });

        if(ids.length > 0){
            $.ajax({
                url: "{{ route('patient-questions.updateCheckbox') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    ids: ids,
                    field: "questions",
                    checked: checked
                },
                success: function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.message,
                        timer: 1200,
                        showConfirmButton: false
                    });
                    table.ajax.reload(null, false);
                }
            });
        }
    });

    // Single checkbox update
    $(document).on('change', '.update-checkbox', function() {
        let id = $(this).data('id');
        let field = $(this).data('field');
        let checked = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('patient-questions.updateCheckbox') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                field: field,
                checked: checked
            },
            success: function(res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message,
                    timer: 1000,
                    showConfirmButton: false
                });
                table.ajax.reload(null, false);
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Gagal update data!'
                });
            }
        });
    });
});
</script>
@endpush
