@extends('layouts.base-adminpage')
@section('title', 'Edit Slider')
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <h5 class="card-header">Edit Sliders</h5>
            <form action="{{ route('sliders.update', $slider->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="card-body">
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" name="image" class="form-control" id="image">

                        <small class="form-text text-muted">
                            Rekomendasi ukuran gambar: 1880 x 707 piksel
                        </small>

                        <div class="mt-2">
                            <label>Current Image:</label><br>
                            <img id="image-preview" src="{{ $slider->getImage() }}" alt="Slider Image" width="150" style="border-radius: 8px;">
                        </div>

                        @error('image')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="image">Mobile Image</label>
                        <input type="file" name="mobile_image" class="form-control" id="mobile_image">

                        <small class="form-text text-muted">
                            Rekomendasi ukuran gambar: ... x ... piksel
                        </small>

                        <div class="mt-2">
                            <label>Current Mobile Image:</label><br>
                            <img id="image-preview" src="{{ $slider->getMobileImage() }}" alt="Slider Image" width="150" style="border-radius: 8px;">
                        </div>

                        @error('image')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" class="form-control" id="title"
                            placeholder="Enter Title" value="{{ old('title', $slider->title) }}">

                        @error('title')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" id="subtitle"
                            placeholder="Enter Subtitle" value="{{ old('subtitle', $slider->subtitle) }}">

                        @error('subtitle')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="subtitle">URL</label>
                        <input type="url" name="url_link" class="form-control" id="url_link"
                            placeholder="Enter URL" value="{{ old('url_link', $slider->url_link) }}">

                        @error('url_link')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="subtitle">Order No</label>
                        <input type="number" name="order_no" class="form-control" id="order_no"
                            placeholder="Enter Order No" value="{{ old('order_no', $slider->order_no) }}">

                        @error('order_no')
                            <div class="text-danger">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>
                    <div class="custom-control custom-checkbox checkbox-primary form-check">
                        <input type="checkbox" name="is_active" class="custom-control-input"
                            id="is_active" {{ $slider->is_active ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">Is Active</label>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('sliders.index') }}" class="btn btn-success text-white">Back</a>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('script-js')
    <script>
        $('#is_active').on('change', function(){
            this.value = this.checked ? 1 : 0;
            console.log(this.value);
        }).change();
    </script>
@endpush
