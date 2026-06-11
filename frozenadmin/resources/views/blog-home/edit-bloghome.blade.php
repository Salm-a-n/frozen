@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-sm border-0 p-4" style="max-width: 700px; margin: auto;">
            <h4 class="fw-semibold text-primary mb-4">Edit Blog For Home Page</h4>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('update-bloghome/' . $blog->uuid) }}" method="POST" enctype="multipart/form-data" id="editBlogForm">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Subtitle <span class="text-danger">*</span></label>
                    <input type="text" name="subtitle" class="form-control"
                        value="{{ old('subtitle', $blog->subtitle) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" rows="5" class="form-control" required 
                        onkeyup="countWords()" onblur="countWords()">{{ old('description', $blog->description) }}</textarea>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <small class="text-muted" id="wordCount">Loading...</small>
                        <small class="text-danger" id="wordLimitError" style="display: none;">⚠️ Exceeds 60 words limit!</small>
                    </div>
                    <small class="text-muted">Maximum 60 words allowed. Current: <span id="currentWordCount">0</span> words</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Image</label><br>
                    @if ($blog->image)
                        <img src="{{ asset($blog->image) }}" alt="Blog Image" width="100" height="80" class="mb-2"
                            style="object-fit: cover; border-radius: 4px;">
                    @endif
                    <input type="file" name="image" class="form-control mt-2">
                    <small class="text-muted">Upload only if you want to change the image. (Max 2MB, JPG, PNG, GIF)</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ url('view-homeblog') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Update Blog</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const MAX_WORDS = 60;
        
        function countWords() {
            const description = document.getElementById('description');
            const wordCountSpan = document.getElementById('wordCount');
            const wordLimitError = document.getElementById('wordLimitError');
            const submitBtn = document.getElementById('submitBtn');
            const currentWordCountSpan = document.getElementById('currentWordCount');
            
            if (!description) return;
            
            // Get the text and clean it
            let text = description.value;
            
            // Remove HTML tags if any
            text = text.replace(/<[^>]*>/g, '');
            
            // Split into words (handle multiple spaces, newlines, etc.)
            const words = text.trim().split(/\s+/).filter(word => word.length > 0);
            const wordCount = words.length;
            
            // Update displays
            if (currentWordCountSpan) {
                currentWordCountSpan.textContent = wordCount;
            }
            
            wordCountSpan.innerHTML = `${wordCount} / ${MAX_WORDS} words`;
            
            // Visual feedback based on word count
            if (wordCount > MAX_WORDS) {
                // Exceeded limit
                wordCountSpan.style.color = 'red';
                wordCountSpan.style.fontWeight = 'bold';
                wordLimitError.style.display = 'block';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.6';
                submitBtn.style.cursor = 'not-allowed';
                description.style.borderColor = '#dc3545';
                description.style.backgroundColor = '#fff8f8';
            } else if (wordCount >= MAX_WORDS - 10) {
                // Approaching limit (50-60 words)
                wordCountSpan.style.color = '#fd7e14';
                wordCountSpan.style.fontWeight = 'bold';
                wordLimitError.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
                description.style.borderColor = '#fd7e14';
                description.style.backgroundColor = '#fffef8';
            } else if (wordCount >= MAX_WORDS - 20) {
                // Getting there (40-50 words)
                wordCountSpan.style.color = '#ffc107';
                wordCountSpan.style.fontWeight = 'normal';
                wordLimitError.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
                description.style.borderColor = '#dee2e6';
                description.style.backgroundColor = 'white';
            } else {
                // Safe zone (0-30 words)
                wordCountSpan.style.color = '#28a745';
                wordCountSpan.style.fontWeight = 'normal';
                wordLimitError.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
                description.style.borderColor = '#dee2e6';
                description.style.backgroundColor = 'white';
            }
            
            // Add visual indicator for empty text
            if (wordCount === 0) {
                wordCountSpan.style.color = '#6c757d';
                description.style.borderColor = '#dee2e6';
                description.style.backgroundColor = 'white';
            }
        }
        
        // Form submission validation
        document.getElementById('editBlogForm').addEventListener('submit', function(e) {
            const description = document.getElementById('description');
            const text = description.value.replace(/<[^>]*>/g, '');
            const words = text.trim().split(/\s+/).filter(word => word.length > 0);
            const wordCount = words.length;
            
            if (wordCount > MAX_WORDS) {
                e.preventDefault();
                alert(`❌ Cannot update blog!\n\nYour description has ${wordCount} words.\nMaximum allowed is ${MAX_WORDS} words.\n\nPlease reduce your description by ${wordCount - MAX_WORDS} words.`);
                description.focus();
                return false;
            }
            
            if (wordCount === 0) {
                e.preventDefault();
                alert('❌ Description cannot be empty!');
                description.focus();
                return false;
            }
            
            // Show confirmation with word count
            return confirm(`📝 Ready to update blog?\n\nTitle: ${document.querySelector('input[name="title"]').value}\nWord Count: ${wordCount}/${MAX_WORDS}\n\nClick OK to update.`);
        });
        
        // Real-time character limit warning (optional - show when approaching)
        function showCharacterWarning() {
            const description = document.getElementById('description');
            const text = description.value;
            
            // If text is very long (around 500 characters for 50 words average)
            if (text.length > 500 && text.split(/\s+/).length < MAX_WORDS) {
                console.log('Long text but within word limit');
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            countWords();
            
            // Add input event for real-time counting
            const description = document.getElementById('description');
            if (description) {
                description.addEventListener('input', countWords);
                description.addEventListener('keyup', countWords);
                description.addEventListener('change', countWords);
            }
            
            // Optional: Add tooltip for word limit info
            const wordCountSpan = document.getElementById('wordCount');
            if (wordCountSpan) {
                wordCountSpan.title = `${MAX_WORDS} words maximum. Current: ${document.getElementById('description')?.value.split(/\s+/).filter(w => w.length > 0).length || 0} words`;
            }
        });
        
        // Prevent paste of too much text
        document.getElementById('description')?.addEventListener('paste', function(e) {
            setTimeout(() => {
                countWords();
                const words = this.value.trim().split(/\s+/).filter(w => w.length > 0);
                if (words.length > MAX_WORDS) {
                    alert(`⚠️ Warning: Pasted text has ${words.length} words.\n\nMaximum allowed is ${MAX_WORDS} words.\nPlease trim your description.`);
                }
            }, 10);
        });
    </script>

    <style>
        #description {
            transition: all 0.3s ease;
            resize: vertical;
        }
        
        #description:focus {
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        #wordCount {
            font-size: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        #wordLimitError {
            font-size: 12px;
            animation: shake 0.5s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .btn-primary:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .alert {
            border-radius: 8px;
        }
        
        .form-label {
            margin-bottom: 0.5rem;
        }
        
        /* Success/Error border animations */
        .border-success {
            border-color: #28a745 !important;
        }
        
        .border-danger {
            border-color: #dc3545 !important;
        }
    </style>
@endsection