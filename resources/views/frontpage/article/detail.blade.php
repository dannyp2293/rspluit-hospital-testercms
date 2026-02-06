@extends('layouts.base-frontpage')
@section('title', 'Detail Article')
@push('style-css')
    <style>
        .breadcrumb-wrap.bg-f {
            background-color: transparent !important;
        }
    </style>
@endpush
@section('content')
<!-- Breadcrumb Section Start -->
<div class="breadcrumb-area bg-ash">
    <div class="breadcrumb-wrap bg-f bg-2 position-relative z-1 round-20"
        style="margin: 0 20px; padding: 100px 0 150px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-article.jpg') }}');
        background-position: left top;
        background-size: 100% auto;">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            {{-- <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">
                    @lang('messages.detail_articles')
                </span>
            </h2> --}}
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Blog Details Section Start -->
<div class="container style-one ptb-120">
    <div class="row">
        <div class="col-xl-8 offset-xl-2">
            <div class="blog-desc">
                <div class="single-img mb-30 position-relative round-20">
                    <img src="{{ $article->getImage() }}" alt="Single Blog" class="round-20">
                    <a href="{{ route('frontpage.detailArticle', $article->slug) }}"
                        class="blog-date text-center d-flex flex-column align-items-center justify-content-center round-10 fs-14 font-secondary bg_secondary text-white"><span
                            class="fs-18 fw-bold ">{{ $article->getDate() }}</span>{{ $article->getMonth() }}</a>
                </div>
                <ul class="blog-metainfo list-unstyled">
                    <li class="position-relative fs-15 d-inline-block">
                        <img src="{{ asset('assets/frontpage/img/icons/user-icon.svg') }}"
                            alt="Icon">By<a href="{{ route('frontpage.detailArticle', $article->slug) }}" class="text-para hover-text-primary">{{ $article->createdBy->name }}</a>
                    </li>
                </ul>
                <div class="single-para">
                    <h1 class="fw-extrabold">{{ ucwords($article->title) }}</h1>
                    {!! $article->content !!}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Blog Details Section End -->
@endsection
