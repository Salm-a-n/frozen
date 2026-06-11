@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 p-4">
        <h4 class="fw-semibold text-primary mb-4">
            <i class="bi bi-journal-text me-2"></i> Add Blog
        </h4>

        <form action="{{ url('post-blog') }}" method="POST" enctype="multipart/form-data" id="homepageBlogForm">
            @csrf

            {{-- 🔹 Select Home Page Blog --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Select Blog <span class="text-danger">*</span></label>
                <select name="home_blog_id" class="form-select" required>
                    <option value="">-- Select Home Page Blog --</option>
                    @foreach($blogs as $blog)
                        <option value="{{ $blog->id }}">{{ $blog->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- 🔹 Background Image --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Background Image <span class="text-danger">*</span></label>
                <input type="file" name="background_image" class="form-control" accept="image/*" required>
            </div>

            {{-- 🔹 Main Title --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Main Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" placeholder="Enter main title" required>
            </div>

            {{-- 🔹 Description --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Main Description <span class="text-danger">*</span></label>
                <textarea name="description" rows="4" class="form-control" placeholder="Enter main description" required></textarea>
            </div>

            <hr class="my-4">

            {{-- 🔹 Blog List Section --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-semibold text-secondary mb-0">Blog List</h5>
    <button type="button" class="btn btn-outline-primary btn-sm" id="addMoreBtn">
        <i class="bi bi-plus-circle me-1"></i> Add More
    </button>
</div>

<div id="blogListContainer">
    <!-- initial item (index 0) -->
    <div class="blog-item border rounded p-3 mb-3 bg-light" data-index="0">
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Blog Title <span class="text-danger">*</span></label>
                <input type="text" name="blog_list[0][title]" class="form-control" required>
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold">Blog Description <span class="text-danger">*</span></label>
                <textarea name="blog_list[0][description]" class="form-control" rows="2" required></textarea>
            </div>

            <!-- File input + delete button live together inside this column -->
            <div class="col-md-3">
                <label class="form-label fw-semibold">Blog Image <span class="text-danger">*</span></label>

                <div class="d-flex gap-2 align-items-end">
                    <input type="file" name="blog_list[0][image]" class="form-control flex-grow-1" accept="image/*" required>

                    <button type="button" class="btn btn-outline-danger btn-sm removeItemBtn d-none" title="Remove">
                        <i class="bi bi-trash"></i>
                    </button>
                    <!-- initial item hides remove: d-none. New items will show remove button. -->
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* optional: keep labels from wrapping awkwardly */
    .blog-item .form-label { white-space: nowrap; }
    /* ensure the file input doesn't get extra small min-width */
    .blog-item input[type="file"] { min-width: 0; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let index = 1;

    const container = document.getElementById('blogListContainer');
    const addMoreBtn = document.getElementById('addMoreBtn');

    addMoreBtn.addEventListener('click', function () {
        const newItem = document.createElement('div');
        newItem.classList.add('blog-item', 'border', 'rounded', 'p-3', 'mb-3', 'bg-light');
        newItem.setAttribute('data-index', index);

        newItem.innerHTML = `
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Blog Title <span class="text-danger">*</span></label>
                    <input type="text" name="blog_list[${index}][title]" class="form-control" required>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Blog Description <span class="text-danger">*</span></label>
                    <textarea name="blog_list[${index}][description]" class="form-control" rows="2" required></textarea>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Blog Image <span class="text-danger">*</span></label>
                    <div class="d-flex gap-2 align-items-end">
                        <input type="file" name="blog_list[${index}][image]" class="form-control flex-grow-1" accept="image/*" required>
                        <button type="button" class="btn btn-outline-danger btn-sm removeItemBtn" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>

            </div>
        `;

        // append and wire up removal
        container.appendChild(newItem);

        const removeBtn = newItem.querySelector('.removeItemBtn');
        removeBtn.addEventListener('click', function () {
            newItem.remove();
        });

        index++;
    });

    // Optional: if you want delete for initial item to be allowed after first add,
    // you can un-hide its remove button when there is more than one item.
    const observer = new MutationObserver(() => {
        const items = container.querySelectorAll('.blog-item');
        if (items.length > 1) {
            // show remove buttons for all except maybe first (if you prefer)
            items.forEach(item => {
                const btn = item.querySelector('.removeItemBtn');
                if (btn) btn.classList.remove('d-none');
            });
        } else {
            // hide remove on single item
            items.forEach(item => {
                const btn = item.querySelector('.removeItemBtn');
                if (btn) btn.classList.add('d-none');
            });
        }
    });

    observer.observe(container, { childList: true });
});
</script>


            {{-- 🔹 Submit + Cancel Buttons --}}
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ url('view-blog') }}" class="btn btn-secondary px-4">
                    <i class="bi bi-arrow-left me-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-2"></i> Submit
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
