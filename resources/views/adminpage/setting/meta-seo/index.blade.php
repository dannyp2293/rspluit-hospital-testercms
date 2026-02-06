@extends('layouts.base-adminpage')
@section('title', 'List Setting Meta SEO')
@section('content')
    <section class="page-content container-fluid">
        @include('layouts.include.adminpage.message')

        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-9">
                        <h5>Setting Meta SEO</h5>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-settings-meta-seo" style="width:100%">
                        <thead>
                            <tr>
                                <th>Meta Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $settingMetaSeo->meta_description }}</td>
                                <td>
                                    <a href="{{ route('settings.meta-seo.edit', $settingMetaSeo->id) }}" class="btn btn-info btn-sm text-white">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
