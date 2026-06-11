@extends('layouts.app')

@section('content')

<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.4);
    }

    .sub-blog-card {
        transition: 0.3s ease;
        border-radius: 18px;
        overflow: hidden;
    }

    .sub-blog-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.15);
    }

    .banner-image {
        height: 350px;
        width: 350px;
        object-fit: contain;
        border-radius: 20px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="container py-4">

    {{-- BACK BUTTON --}}
   <a href="{{ url('view-blog') }}" 
   class="btn btn-outline-primary mb-4 px-2 py-1" 
   style="font-size: 14px; width: 120px;">
    <i class="bi bi-arrow-left-circle me-2"></i> Back
</a>
    <h2 style="margin-left:20px" class="text-primary">Blog List</h2>



    {{-- Main Blog Section --}}
    <div class="glass-card p-4 mb-5">
        
        <h4 class="fw-bold mb-3 text-primary">{{ $blog->title }}</h4>

        <img 
            src="{{ asset($blog->background_image) }}" 
            class="banner-image mb-4"
        >

        <p class="fs-6 text-dark lh-lg">
            {{ $blog->description }}
        </p>

        <p class="text-muted small mt-3">
            <i class="bi bi-clock-history"></i>
            Updated on: {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}
        </p>

    </div>

    {{-- Sub Blogs --}}
    <h4 class="fw-bold mb-4">
        <i class="bi bi-diagram-3-fill text-primary me-2"></i>
        Sub Blog Sections ({{ $blogLists->count() }})
    </h4>

    <div class="row g-4">
        @foreach($blogLists as $item)
        <div class="col-md-4">

            <div class="sub-blog-card glass-card h-100 p-2">

                <img 
                    src="{{ asset($item->blog_image) }}" 
                    class="w-100"
                    style="height:170px; object-fit:contain; border-radius:15px;"
                >

                <div class="p-3">
                    <h6 class="fw-bold">{{ $item->blog_title }}</h6>
                    <p class="text-muted small">
                        {{ $item->blog_description }}
                    </p>

                </div>

            </div>

        </div>
        @endforeach
    </div>

</div>
@endsection
