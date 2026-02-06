@extends('layouts.base-adminpage')

@section('title', 'Edit Company')

@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Edit Company</h5>

        <form action="{{ route('mcu-company.update', $company->id) }}" method="POST">
            @csrf
            @method('PUT') {{-- penting untuk update --}}

            <div class="card-body">
                {{-- Company Name --}}
                <div class="form-group mb-3">
                    <label for="name">Company Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           id="name"
                           value="{{ old('name', $company->name) }}"
                           placeholder="Enter company name">
                    @error('name')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

               {{-- Is Active --}}
                <div class="form-check mb-3">
                    <input type="hidden" name="is_active" value="0">

                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        id="is_active"
                        {{ old('is_active', $company->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

            </div>

            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('mcu-company.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</section>
@endsection
