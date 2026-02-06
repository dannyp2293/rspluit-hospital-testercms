@extends('layouts.base-adminpage')
@section('title', 'Create Mcu Packages')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Create Mcu Packages</h5>
        <form action="{{ route('mcu-packages.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="form-group">
                    <div class="form-group">
                    <label for="name">Package Name</label>
                    <input type="text" name="name" class="form-control" id="name"
                        value="{{ old('name') }}">

                    @error('name')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                  <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" name="description" class="form-control" id="description"
                        value="{{ old('description') }}">

                    @error('description')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price">Price </label>
                    <input type="numeric" name="price" class="form-control" id="price"
                        value="{{ old('price') }}">

                    @error('price')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="custom-control custom-checkbox checkbox-primary form-check">
                    <input type="checkbox" name="is_active" class="custom-control-input"
                        id="is_active">
                    <label class="custom-control-label" for="is_active">Is Active</label>
                </div>
            </div>
            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('mcu-packages.index') }}" class="btn btn-success text-white">Back</a>
            </div>
        </form>
    </div>
</section>
@endsection

@push('script-js')
<script>
    $('#is_active').on('change', function() {
        this.value = this.checked ? 1 : 0;
        console.log(this.value);
    }).change();
</script>
@endpush
