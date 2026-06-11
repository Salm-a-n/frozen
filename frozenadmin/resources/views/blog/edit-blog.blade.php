@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4>Edit Blog</h4>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <script>
                    setTimeout(() => {
                        const alert = document.getElementById('success-alert');
                        if (alert) {
                            alert.classList.remove('show');
                            alert.classList.add('fade');
                            setTimeout(() => alert.remove(), 500);
                        }
                    }, 3000);
                </script>
            @endif

            <form action="{{ url('update-blog/'.$blog->uuid) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Home Page Blog</label>
                    <input type="text" class="form-control" value="{{ $homeBlog->title ?? 'Not Selected' }}" readonly>
                </div>

                <h5 class="fw-bold">Main Blog</h5>

                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $blog->title }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="8">{{ $blog->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Background Image</label><br>
                    <img src="{{ asset($blog->background_image) }}" width="200" height="200" style="object-fit: contain" class="mb-2 rounded shadow">
                    <input type="file" name="background_image" class="form-control mt-2">
                    <small class="text-muted">Leave empty to keep current image.</small>
                </div>

                <hr>

                <h5 class="fw-bold">Sub Blogs</h5>

                <div id="sub-blogs-container">
                    @foreach($subBlogs as $i => $sub)
                    <div class="p-3 border rounded mb-3 sub-blog-item" data-index="{{ $i }}">
                        <input type="hidden" name="sub_uuid[]" value="{{ $sub->uuid }}">

                        <label>Sub Title</label>
                        <input type="text" name="sub_title[]" value="{{ $sub->blog_title }}" class="form-control">

                        <label class="mt-2">Description</label>
                        <textarea name="sub_description[]" class="form-control" rows="8">{{ $sub->blog_description }}</textarea>

                        <label class="mt-2">Image</label><br>
                        <img src="{{ asset($sub->blog_image) }}" width="200" height="200" style="object-fit: contain" class="rounded mb-2 shadow">
                        <input type="file" name="sub_image[]" class="form-control mt-2">
                        <small class="text-muted">Leave empty to keep current image.</small>

                        <button type="button" 
                            class="btn btn-danger btn-sm mt-3"
                            onclick="deleteSub('{{ $sub->uuid }}')">
                            Delete Item
                        </button>
                    </div>
                    @endforeach
                </div>

                <!-- BUTTONS AT BOTTOM -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ url('view-blog') }}" class="btn btn-secondary px-4">
                        <i class="bi bi-arrow-left me-2"></i> Cancel
                    </a>
                    
                    <div class="d-flex gap-2">
                        <button type="button" id="addSubBlogBtn" class="btn btn-success">
                            <i class="bi bi-plus-circle me-2"></i> + Add New Sub Blog
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-2"></i> Update Blog
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

<form id="deleteSubForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
    // Delete existing sub blog
    function deleteSub(uuid) {
        if (!confirm('Are you sure you want to delete this sub blog?')) return;
        let form = document.getElementById('deleteSubForm');
        form.action = '/delete-blog-list/' + uuid;
        form.submit();
    }

    // Add new sub blog
    document.getElementById('addSubBlogBtn').addEventListener('click', function() {
        const container = document.getElementById('sub-blogs-container');
        const newIndex = container.children.length;
        
        const newItem = document.createElement('div');
        newItem.className = 'p-3 border rounded mb-3 sub-blog-item';
        newItem.setAttribute('data-index', newIndex);
        newItem.innerHTML = `
            <label>Sub Title</label>
            <input type="text" name="sub_title[]" class="form-control" required>
            
            <label class="mt-2">Description</label>
            <textarea name="sub_description[]" class="form-control" rows="8" required></textarea>
            
            <label class="mt-2">Image</label><br>
            <input type="file" name="sub_image[]" class="form-control mt-2" required>
            <small class="text-muted">Image is required for new sub blogs.</small>
            
            <button type="button" class="btn btn-danger btn-sm mt-3 remove-new-item">Remove</button>
        `;
        
        container.appendChild(newItem);
        
        // Add remove functionality for new item
        const removeBtn = newItem.querySelector('.remove-new-item');
        removeBtn.addEventListener('click', function() {
            newItem.remove();
        });
        
        // Scroll to the new item
        newItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
</script>

<style>
    .sub-blog-item {
        background-color: #fafafa;
        transition: all 0.3s;
    }
    .sub-blog-item:hover {
        background-color: #f5f5f5;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
</style>
@endsection