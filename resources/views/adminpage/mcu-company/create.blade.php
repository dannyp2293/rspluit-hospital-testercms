@extends('layouts.base-adminpage')
@section('title', 'Create Mcu Packages')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Create Companie Name</h5>
        <form action="{{ route('mcu-company.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="form-group">
                    <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" class="form-control" id="name"
                        placeholder="Companie Name" value="{{ old('name') }}">

                    @error('name')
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
                <a href="{{ route('mcu-company.index') }}" class="btn btn-success text-white">Back</a>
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
