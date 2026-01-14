@extends('front.layouts.app')

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header" style="margin-bottom: 90px;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px">
                <h3 class="display-4 text-white text-uppercase">{{ $data->title }}</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('home') }}">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                     <p class="m-0 text-uppercase"><a class="text-white" href="{{ route('blog') }}">Blog</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">{{ $data->title }}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Blog Detail Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <!-- Blog Detail Content -->
                    <div class="mb-5">
                        @if($data->image)
                        <img class="img-fluid w-100 rounded mb-5" src="{{ asset($data->image) }}" alt="{{ $data->title }}" style="object-fit:cover; max-height: 500px;">
                        @endif
                        <div class="mb-4">
                            <span class="text-primary text-uppercase me-2"><i class="fa fa-user me-2"></i>{{ $data->author ?? 'Admin' }}</span>
                            <span class="text-primary text-uppercase"><i class="fa fa-calendar me-2"></i>{{ $data->published_at ? \Carbon\Carbon::parse($data->published_at)->format('d M, Y') : $data->created_at->format('d M, Y') }}</span>
                        </div>
                        <h1 class="mb-4">{{ $data->title }}</h1>
                        
                        <div class="blog-content">
                            {!! $data->content !!}
                        </div>
                    </div>
                    <!-- Blog Detail Content End -->
                </div>

                <!-- Sidebar Start -->
                <div class="col-lg-4">
                    <!-- Recent Post Start -->
                    @if(isset($related) && $related->count() > 0)
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Recent Post</h3>
                        </div>
                        @foreach($related as $item)
                        <div class="d-flex rounded overflow-hidden mb-3">
                            @if($item->image)
                            <img class="img-fluid" src="{{ asset($item->image) }}" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            @else
                            <img class="img-fluid" src="{{ asset('front/img/course-1.jpg') }}" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            @endif
                            <a href="{{ route('blog', $item->slug) }}" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0 w-100">
                                {{ Str::limit($item->title, 50) }}
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    <!-- Recent Post End -->
                </div>
                <!-- Sidebar End -->
            </div>
        </div>
    </div>
    <!-- Blog Detail End -->
@endsection
