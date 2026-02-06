@extends('layouts.base-adminpage')

@section('title', 'List Mcu Package')

@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-9">
                        <h5>List Mcu Package</h5>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="{{ route('mcu-packages.create') }}" class="btn btn-success btn-sm text-white">Add</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-mcu_packages" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Paket</th>
                                <th>Description</th>
                                <th>Price</th>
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
    <script>
        $(function() {
            // Init DataTable
            let table = $('#table-mcu_packages').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('mcu-packages.data') }}",
                columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
                        { data: 'name', name: 'name' },
                        { data: 'description', name: 'description' },
                        { data: 'price', name: 'price' },
                        { data: 'is_active', name: 'is_active', orderable:false, searchable:false },
                        {
                        data: 'id', name: 'id', orderable:false, searchable:false,
                            render: function(id){
                                let editUrl = "{{ route('mcu-packages.edit', ':id') }}".replace(':id', id);
                                let deleteUrl = "{{ route('mcu-packages.destroy', ':id') }}".replace(':id', id);
                                return `
                                    <a href="${editUrl}" class="btn btn-sm btn-primary">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-url="${deleteUrl}">Delete</button>
                                `;
                            }
                        }
                    ],
                    columnDefs: [{ targets:[4,5], className:'text-center' }]
            });
            // Event handler tombol delete
            $(document).on('click', '.btn-delete', function() {
                let deleteUrl = $(this).data('url');

               Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    type: 'warning',            // <-- GANTI icon -> type
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    // Di versi lama, pakai result.value
                    if (result.value) {
                        $.ajax({
                            url: deleteUrl,
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                _method: 'DELETE'
                            },
                            success: function(response) {
                                Swal.fire('Terhapus!', response.message, 'success');
                                table.ajax.reload();
                            },
                            error: function() {
                                Swal.fire('Error!', 'Gagal menghapus data.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
