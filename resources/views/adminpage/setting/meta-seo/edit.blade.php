@extends('layouts.base-adminpage')
@section('title', 'Edit Setting | Meta SEO')
@section('content')
<section class="page-content container-fluid">
    @include('layouts.include.adminpage.message')

    <div class="card">
        <h5 class="card-header">Edit Setting Meta SEO</h5>
        <form action="{{ route('settings.meta-seo.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="card-body">
                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $settingMetaSeo->meta_description) }}">
                    @error('meta_description')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="canonical_url">Canonical URL</label>
                    <input type="text" name="canonical_url" class="form-control" id="canonical_url"
                        placeholder="Enter Canonical URL" value="{{ old('canonical_url', $settingMetaSeo->canonical_url) }}">

                    @error('canonical_url')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="open_graph_title">Open Graph Title</label>
                    <input type="text" name="open_graph_title" class="form-control" id="open_graph_title"
                        placeholder="Open Graph Title" value="{{ old('open_graph_title', $settingMetaSeo->open_graph_title) }}">

                    @error('open_graph_title')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="open_graph_description">Open Graph Description</label>
                    <input type="text" name="open_graph_description" class="form-control" id="open_graph_description"
                        placeholder="Open Graph Description" value="{{ old('open_graph_description', $settingMetaSeo->open_graph_description) }}">

                    @error('open_graph_description')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="open_graph_image">Open Graph Image</label>
                    <input type="text" name="open_graph_image" class="form-control" id="open_graph_image"
                        placeholder="Open Graph Description" value="{{ old('open_graph_image', $settingMetaSeo->open_graph_image) }}">

                    @error('open_graph_image')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="open_graph_url">Open Graph URL</label>
                    <input type="text" name="open_graph_url" class="form-control" id="open_graph_url"
                        placeholder="Open Graph URL" value="{{ old('open_graph_url', $settingMetaSeo->open_graph_url) }}">

                    @error('open_graph_url')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="open_graph_type">Open Graph Type</label>
                    <input type="text" name="open_graph_type" class="form-control" id="open_graph_type"
                        placeholder="Open Graph Type" value="{{ old('open_graph_type', $settingMetaSeo->open_graph_type) }}">

                    @error('open_graph_type')
                        <div class="text-danger">
                            <small>{{ $message }}</small>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="card-footer bg-light">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('settings.meta-seo.index') }}" class="btn btn-success text-white">Back</a>
            </div>
        </form>
    </div>
</section>
@endsection
