@extends('layouts.base-adminpage')

@section('title', 'Edit Mcu Package')

@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Edit Mcu Package</h5>
        <form action="{{ route('mcu-packages.update', $mcuPackage->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group mb-3">
                    <label for="name">Package Name</label>
                    <input type="text" name="name" class="form-control" id="name"
                        value="{{ old('name', $mcuPackage->name) }}" placeholder="Enter package name">
                    @error('name')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <input type="text" name="description" class="form-control" id="description"
                        value="{{ old('description', $mcuPackage->description) }}" placeholder="Enter description">
                    @error('description')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="price">Price</label>
                    <input type="text" name="price" class="form-control" id="price"
                        value="{{ old('price', number_format($mcuPackage->price, 0, ',', '.')) }}" placeholder="Enter price">
                    @error('price')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="hidden" name="is_active" value="0"> {{-- ✅ default unchecked --}}
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                        {{ old('is_active', $mcuPackage->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Is Active</label>
                </div>
            </div>

            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('mcu-packages.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</section>
@endsection

@push('script-js')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const priceInput = document.getElementById("price");

    // format angka pakai titik ribuan
    priceInput.addEventListener("input", function () {
        let value = this.value.replace(/\./g, ""); // hapus titik lama
        if (!isNaN(value) && value !== "") {
            this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        } else {
            this.value = "";
        }
    });

    // sebelum submit hapus separator
    priceInput.form.addEventListener("submit", function () {
        let raw = priceInput.value.replace(/\./g, "");
        priceInput.value = raw;
    });
});
</script>
@endpush

