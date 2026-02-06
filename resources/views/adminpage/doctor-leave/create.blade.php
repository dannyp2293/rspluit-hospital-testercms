@extends('layouts.base-adminpage')
@section('title', 'Create Doctor Leave')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Create Doctor Leave</h5>
        <form action="{{ route('doctor-leaves.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="form-group">
                    <label for="doctor_id">Doctor Name</label>
                    <select name="doctor_id" id="doctor_id" class="form-control">
                        <option value="">-- Select Doctor --</option>
                        @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">{{ $doctor->full_name }}</option>
                        @endforeach
                    </select>

                    @error('doctor_id')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="start_date" name="start_date" class="form-control" id="start_date"
                        placeholder="Start Date Leave" value="{{ old('start_date') }}">

                    @error('start_date')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">End Date </label>
                    <input type="end_date" name="end_date" class="form-control" id="end_date"
                        placeholder="End Date Leave" value="{{ old('end_date') }}">

                    @error('end_date')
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
                <a href="{{ route('doctor-leaves.index') }}" class="btn btn-success text-white">Back</a>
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
        $('#start_date, #end_date').datepicker({
            format: 'yyyy-mm-dd',
            orientation: "top auto",
            autoclose: true,
            todayHighlight: true
        });
    });

    $('#doctor_id').select2();
</script>
@endpush
