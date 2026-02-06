@extends('layouts.base-adminpage')
@section('title', 'Create Partner')
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <h5 class="card-header">Create Partner</h5>
            <form action="{{ route('partners.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div class="form-group">
                        <label for="title">Partner Name</label>
                        <input type="text" name="partner_name" class="form-control" id="partner_name"
                            placeholder="Enter Partner Name" value="{{ old('partner_name') }}">

                        @error('partner_name')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="image">Partner Image</label>
                        <input type="file" name="partner_image" class="form-control" id="image">

                        <small class="form-text text-muted">
                            Rekomendasi ukuran gambar: 570 x 638 piksel
                        </small>

                        @error('partner_image')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="subtitle">Order No</label>
                        <input type="number" name="order_no" class="form-control" id="order_no"
                            placeholder="Enter Order No" value="{{ old('order_no') }}">

                        @error('order_no')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('partners.index') }}" class="btn btn-success text-white">Back</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('script-js')
@endpush
