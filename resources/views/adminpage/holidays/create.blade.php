@extends('layouts.base-adminpage')
@section('title', 'Create National Holiday')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Create National Holiday</h5>
        <form action="{{ route('holidays.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

              <div class="form-group">
                    <label for="holiday_date">Holiday Date</label>
                    <input type="holiday_date" name="holiday_date" class="form-control" id="holiday_date"
                        placeholder="Holiday Date" value="{{ old('holiday_date') }}">

                    @error('holiday_date')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" name="description" class="form-control" id="description"
                        placeholder="Enter description" value="{{ old('description') }}">

                    @error('description')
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
                <a href="{{ route('holidays.index') }}" class="btn btn-success text-white">Back</a>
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

    var dateToday = new Date();

    $(function() {
        $('#holiday_date').datepicker({
            format: 'yyyy-mm-dd',
            orientation: "top auto",
            autoclose: true,
            todayHighlight: true
        });
    });

    $('#doctor_id').select2();
</script>
@endpush
