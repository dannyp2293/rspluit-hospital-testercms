@extends('layouts.base-adminpage')

@section('title', 'Import Data MCU')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">📥 Import Data MCU (Excel)</h5>
    </div>

    <div class="card-body">
        {{-- <div class="alert alert-info">
            <strong>Petunjuk:</strong>
            Upload file Excel (.xlsx / .xls) berisi daftar karyawan MCU.
            Data akan otomatis masuk ke tabel <b>mcu_patients</b> dan <b>mcu_patient_histories</b>.
        </div> --}}

        <form id="importForm" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Upload File Excel</label>
                <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls" required>
            </div>

            <button type="submit" class="btn btn-primary px-4" id="btnImport">
                <span id="btnImportText">Import</span>
                <span id="btnImportLoading" class="d-none">
                    <span class="spinner-border spinner-border-sm"></span> Mengupload...
                </span>
            </button>

            <a href="#" class="btn btn-outline-secondary ms-2">
                Download Template
            </a>
        </form>

    </div>
</div>
@endsection

@push('script-js')
<script>
$(document).ready(function() {

    $('#importForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $('#btnImport').prop('disabled', true);
        $('#btnImportText').addClass('d-none');
        $('#btnImportLoading').removeClass('d-none');

        $.ajax({
            url: "{{ route('mcu-records.import-employees') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {

                $('#btnImport').prop('disabled', false);
                $('#btnImportText').removeClass('d-none');
                $('#btnImportLoading').addClass('d-none');

                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.message,
                        timer: 1800,
                        showConfirmButton: false
                    });

                    $('#file').val('');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: res.message,
                    });
                }
            },
            error: function(err) {

                $('#btnImport').prop('disabled', false);
                $('#btnImportText').removeClass('d-none');
                $('#btnImportLoading').addClass('d-none');

                let msg = "Terjadi kesalahan.";

                if (err.responseJSON && err.responseJSON.message) {
                    msg = err.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: msg,
                });
            }
        });

    });

});
</script>
@endpush
