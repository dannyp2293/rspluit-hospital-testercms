@extends('layouts.base-frontpage')
@section('title', 'List Article')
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
    style="margin: 0 20px; padding: 100px 0 253px; background-image: url('{{ asset('assets/frontpage/img/breadcrumb/br-article.jpg') }}');
        background-position: left top;
        background-size: 100% auto;">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-one position-absolute z-1 bounce">
        <img src="{{ asset('assets/frontpage/img/breadcrumb/br-shape-1.png') }}" alt="Shape" class="br-shape-two position-absolute z-1 rotate">
        <div class="container">
            {{-- <h2 class="section-title fw-bold text-white text-center mb-13">
                <span class="breadcrumb-area-style">
                    @lang('messages.articles')
                </span>
            </h2> --}}
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Blog Section Start -->
<div class="container style-one ptb-120">
    <div class="row justify-content-center">
        @foreach ($articles as $article)
            <div class="col-xl-4 col-md-6">
                <div class="blog-card style-four round-20 mb-30 transition">
                    <div class="blog-img position-relative img-hover overflow-hidden round-20">
                        <img src="{{ $article->getImage() }}" alt="Blog Image" class="round-20 transition">
                        <a href="{{ route('frontpage.detailArticle', $article->slug) }}" class="blog-date text-center d-flex flex-column align-items-center justify-content-center round-10 fs-14 font-secondary bg_secondary text-white">
                            <span class="fs-18 fw-bold ">{{ $article->getDate() }}</span> {{ $article->getMonth() }}
                        </a>
                    </div>
                    <div class="blog-info">
                        <h3 class="fs-24 fw-extrabold mb-15">
                            <a href="{{ route('frontpage.detailArticle', $article->slug) }}" class="text-title link-hover-primary hover-text-primary">{{ ucwords($article->title) }}</a>
                        </h3>
                        <a href="{{ route('frontpage.detailArticle', $article->slug) }}" class="btn style-three font-secondary fw-semibold position-relative z-1 round-10">
                            <span>
                                Read More
                                <img src="{{ asset('assets/frontpage/img/icons/long-arrow-right-blue.svg') }}" alt="Icon" class="transition icon-left">
                            </span>
                            <img src="{{ asset('assets/frontpage/img/icons/long-arrow-right-blue.svg') }}" alt="Icon" class="transition icon-right">
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <ul class="page-nav pagination justify-content-center mb-0 mt-4">
        {{ $articles->links() }}
    </ul>
</div>
<!-- Blog Details Section End -->
@endsection
