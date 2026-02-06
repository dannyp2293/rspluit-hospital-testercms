@extends('layouts.base-adminpage')
@section('title', 'Edit Medical Specialty')
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <h5 class="card-header">Edit Medical Specialty</h5>
            <form action="{{ route('medical-specialties.update', $medicalSpecialty->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="card-body">
                    <div class="form-group">
                        <label for="name_id">Name ID</label>
                        <input type="text" name="name_id" class="form-control" id="name_id"
                            placeholder="Enter Name ID" value="{{ old('name_id', $medicalSpecialty->name_id) }}">

                        @error('name_id')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name_en">Name EN</label>
                        <input type="text" name="name_en" class="form-control" id="name_en"
                            placeholder="Enter Name EN" value="{{ old('name_en', $medicalSpecialty->name_en) }}">

                        @error('name_en')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="medinfras_service_unit_code">Medinfras Service Unit Code</label>
                        <input type="text" name="medinfras_service_unit_code" class="form-control" id="medinfras_service_unit_code"
                            placeholder="Medinfras Service Unit Code" value="{{ old('medinfras_service_unit_code', $medicalSpecialty->medinfras_service_unit_code) }}">

                        @error('medinfras_service_unit_code')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('medical-specialties.index') }}" class="btn btn-success text-white">Back</a>
                </div>
            </form>
        </div>
    </section>
@endsection
