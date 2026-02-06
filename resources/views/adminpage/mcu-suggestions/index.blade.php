@extends('layouts.base-adminpage')
@section('title', 'Mcu-suggetions')

@section('content')
<section class="page-content container-fluid">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Mcu Suggestions List</h5>
            <button class="btn btn-success btn-sm text-white" id="btn-add">Add Suggestions</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="table-mcu-suggestions" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Descriptions</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="idModal" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="agentForm">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                <input type="hidden" name="id" id="agent-id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="roleModalLabel">Tambah Agent</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="suggest_name" id="suggest_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Descriptions</label>
                            <textarea name="Descriptions" id="Descriptions" class="form-control">

                            </textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@push('script-js')
<script src="{{ asset('assets/adminpage/js/sweetalert/sweetalert2@11.js') }}"></script>
<script>
$(document).ready(function () {
    // Init DataTable
    var table = $('#table-mcu-suggestions').DataTable({
        processing: true,
        serverSide: true,
        order: [[0,'desc']],
        ajax: '{{ route("mcu-suggestions.data") }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'description', name: 'description' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // Tambah
    $('#btn-add').click(function () {
        $('#roleModalLabel').text('Tambah Suggestion');
        $('#form-method').val('POST');
        $('#agent-id').val('');
        $('#suggest_name').val('');
        $('#Descriptions').val('');
        $('#idModal').modal('show');
    });

    // Simpan (create/update)
    $('#agentForm').submit(function (e) {
        e.preventDefault();
        var id = $('#agent-id').val();
        var method = $('#form-method').val();
        var url = method === 'POST'
            ? '{{ route("mcu-suggestions.store") }}'
            : '{{ route("mcu-suggestions.update", ":id") }}'.replace(':id', id);

        $.ajax({
            url: url,
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                Swal.fire('Berhasil', res.message, 'success').then(() => {
                    $('#idModal').modal('hide');
                    table.ajax.reload(null, false);
                });
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON.message ?? 'Terjadi kesalahan.', 'error');
            }
        });
    });

    // Edit
    $('#table-mcu-suggestions').on('click', '.btn-edit', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var description = $(this).data('description');

        $('#roleModalLabel').text('Edit Suggestion');
        $('#form-method').val('PUT');
        $('#agent-id').val(id);
        $('#suggest_name').val(name);
        $('#Descriptions').val(description);
        $('#idModal').modal('show');
    });

    // Delete
    $(document).on('click', '.btn-delete', function (e) {
        e.preventDefault();
        var id = $(this).data('id');
        Swal.fire({
            title: "Are you sure?",
            text: "Anda yakin ingin menghapus data ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes!",
            cancelButtonText: "No",
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('mcu-suggestions.destroy', ':id') }}".replace(':id', id),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (res) {
                        Swal.fire('Berhasil', res.message, 'success');
                        table.ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        Swal.fire('Error', 'Gagal menghapus data.', 'error');
                    }
                });
            }
        });
    });
});
</script>

@endpush
