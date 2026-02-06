@extends('layouts.base-adminpage')

@section('title', 'List Perusahaan')

@push('style-css')
{{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"> --}}
@endpush

@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-9">
                    <h5>List Companies</h5>
                </div>
                <div class="col-md-3 text-end">
                    <a href="{{ route('mcu-company.create') }}" class="btn btn-success btn-sm text-white">
                        <i class="bi bi-plus-circle"></i> Add
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle" id="companies-table" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Company Name</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="width: 120px;">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection

@push('script-js')
<script src="{{ asset('assets/adminpage/js/sweetalert2@11.js') }}"></script>
<script src="{{ asset('assets/adminpage/js/moment.min.js') }}"></script>
<script>
$(function () {
    let table = $('#companies-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        ajax: "{{ route('mcu-company.data') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'is_active', name: 'is_active', className: 'text-center', orderable: false, searchable: false },
            {
                data: 'created_at',
                name: 'created_at',
                render: function (data) {
                    return moment(data).format('DD-MM-YYYY HH:mm');
                }
            },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
        ],
    });

    // Delete
    $(document).on('click', '.btn-delete', function () {
        let id = $(this).data('id');
        let url = "{{ route('mcu-company.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: "Apakah Anda yakin?",
            text: "Data ini akan dihapus permanen!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, hapus!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire("Berhasil!", res.message, "success");
                    },
                    error: function () {
                        Swal.fire("Gagal!", "Terjadi kesalahan saat menghapus data", "error");
                    }
                });
            }
        });
    });
});
</script>
@endpush
