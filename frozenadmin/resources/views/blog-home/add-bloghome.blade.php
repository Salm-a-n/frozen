@extends('layouts.app')
@section('content')
    <div class="container mt-5 d-flex justify-content-center">
        <div class="card shadow-sm p-4 w-100" style="max-width: 600px;">
            <h4 class="text-center mb-4 text-primary fw-semibold">Add Blog For Home Page</h4>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('post-homeblog') }}" method="POST" enctype="multipart/form-data" id="blogForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" placeholder="Enter title"
                        value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Subtitle</label><span class="text-danger">*</span></label>
                    <input type="text" name="subtitle" class="form-control" placeholder="Enter subtitle"
                        value="{{ old('subtitle') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" rows="5" class="form-control" placeholder="Enter description (Maximum 60 words)" required onkeyup="countWords()">{{ old('description') }}</textarea>
                    <small class="text-muted" id="wordCount">0 / 60 words</small>
                   
                <div class="mb-3">
                    <label class="form-label fw-semibold">Image</label><span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ url('view-homeblog') }}" class="btn btn-secondary fw-semibold">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary fw-semibold" id="submitBtn">
                        Submit
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function countWords() {
            const description = document.getElementById('description').value;
            const wordCountSpan = document.getElementById('wordCount');
            const wordLimitError = document.getElementById('wordLimitError');
            const submitBtn = document.getElementById('submitBtn');
            
            // Trim whitespace and split by spaces, filter out empty strings
            const words = description.trim().split(/\s+/).filter(word => word.length > 0);
            const wordCount = words.length;
            const maxWords = 60;
            
            // Update word count display
            wordCountSpan.textContent = `${wordCount} / ${maxWords} words`;
            
            // Change color based on word count
            if (wordCount > maxWords) {
                wordCountSpan.style.color = 'red';
                wordLimitError.style.display = 'block';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
                submitBtn.style.cursor = 'not-allowed';
            } else {
                wordCountSpan.style.color = wordCount > maxWords - 10 ? 'orange' : 'green';
                wordLimitError.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
            }
            
            // Optional: Add visual feedback for approaching limit
            if (wordCount >= maxWords - 5 && wordCount <= maxWords) {
                wordCountSpan.style.color = 'orange';
                wordCountSpan.style.fontWeight = 'bold';
            } else if (wordCount < maxWords - 5) {
                wordCountSpan.style.fontWeight = 'normal';
            }
        }
        
        // Add form submission validation
        document.getElementById('blogForm').addEventListener('submit', function(e) {
            const description = document.getElementById('description').value;
            const words = description.trim().split(/\s+/).filter(word => word.length > 0);
            const maxWords = 60;
            
            if (words.length > maxWords) {
                e.preventDefault();
                alert(`Please limit your description to ${maxWords} words. Current word count: ${words.length} words.`);
                return false;
            }
        });
        
        // Call countWords on page load if there's existing text
        document.addEventListener('DOMContentLoaded', function() {
            countWords();
        });
    </script>

    <style>
        #wordCount {
            font-size: 12px;
            margin-top: 5px;
            transition: all 0.3s ease;
        }
        
        #description {
            resize: vertical;
            transition: border-color 0.3s ease;
        }
        
        #description:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        .word-limit-exceeded {
            border-color: red !important;
        }
    </style>
@endsection