@extends('layouts.base-adminpage')

@section('title', 'Edit National Holiday')

@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Edit National Holiday Date</h5>

      <form action="{{ route('holidays.update', $nationalholiday) }}" method="POST">

            @csrf
            @method('PATCH')

            <div class="card-body">

                <div class="form-group">
                    <label for="holiday_date">Holiday Date</label>
                    <input type="text" name="holiday_date" class="form-control" id="holiday_date"
                        placeholder="Start Date" value="{{ old('holiday_date', $nationalholiday->holiday_date) }}">
                    @error('holiday_date')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" name="description" class="form-control" id="description"
                        placeholder="Enter Holiday Description" value="{{ old('description', $nationalholiday->description) }}">
                    @error('description')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="custom-control custom-checkbox checkbox-primary form-check">
                    <input type="checkbox" name="is_active" class="custom-control-input" id="is_active"
                        value="1" {{ old('is_active', $nationalholiday->is_active) ? 'checked' : '' }}>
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
    // Update value untuk checkbox agar dikirim sebagai 1/0
    $('#is_active').on('change', function () {
        this.value = this.checked ? 1 : 0;
        console.log('Checkbox value:', this.value);
    }).change();

    // Inisialisasi datepicker
    $(function () {
        $('#holiday_date').datepicker({
            format: 'yyyy-mm-dd',
            orientation: "top auto",
            autoclose: true,
            todayHighlight: true
        });
    });
</script>
@endpush
