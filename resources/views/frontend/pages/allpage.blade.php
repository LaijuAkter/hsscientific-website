@extends('frontend.master')
@section('content')

    <div class="breadcrumb-area">
        <div class="container">
            <h1>{{ $page->page_name }}</h1>
            <a href="{{ route('home') }}">Home</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="#">{{ $page->page_name }}</a>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <section class="contact spad">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">
                    <div class="contact__content">
                        @forelse ($page_cont as $content)
                            @if (!empty($content->detail))
                                <div class="mb-5">
                                    @if (!empty($content->para_title))
                                        <h4 class="mb-3">{{ $content->para_title }}</h4>
                                    @endif
                                    <div class="content-detail">
                                        {!! $content->detail !!}
                                    </div>
                                </div>
                            @endif
                        @empty
                            <p class="text-muted text-center">No details found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
