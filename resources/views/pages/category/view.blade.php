@extends('layout.master')
@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/easymde/easymde.min.css') }}" rel="stylesheet" />

@endpush

@section('content')
    @include('includes.messages')
   <!-- CATEGORY DETAIL VIEW -->
<nav class="page-breadcrumb">
    <h4>
        <i class="fas fa-newspaper"></i>
        Detailed Category Information
    </h4>
</nav>

<div class="row">
    <div class="col-12">
        <div class="detail-card">
            <div class="detail-banner"></div>
            <div class="detail-content">
                
                <!-- Media Preview Section -->
                <div class="media-grid">
                    <!-- Video Preview -->
                    <div class="media-card">
                        <div class="media-icon-badge">
                            <i class="fas fa-video"></i>
                        </div>
                        <div class="media-content">
                            @if($category->file_path && file_exists(public_path('assets/category/video/' . $category->file_path)))
                                <video class="media-preview" controls>
                                    <source src="{{ asset('assets/category/video/' . $category->file_path) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <div class="media-placeholder">
                                    <i class="fas fa-video"></i>
                                    <p>No Video Uploaded</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Image Preview -->
                    <div class="media-card">
                        <div class="media-icon-badge">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="media-content">
                            @if($category->image_path && file_exists(public_path('assets/category/image/' . $category->image_path)))
                                <img src="{{ asset('assets/category/image/' . $category->image_path) }}" alt="Category Image" class="media-preview">
                            @else
                                <div class="media-placeholder">
                                    <i class="fas fa-image"></i>
                                    <p>No Image Uploaded</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Audio Preview -->
                    <div class="media-card">
                        <div class="media-icon-badge">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="media-content">
                            @if($category->audio_path && file_exists(public_path('assets/category/audio/' . $category->audio_path)))
                                <div class="audio-wrapper">
                                    <i class="fas fa-music fa-3x"></i>
                                    <audio controls class="w-100">
                                        <source src="{{ asset('assets/category/audio/' . $category->audio_path) }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                            @else
                                <div class="media-placeholder">
                                    <i class="fas fa-music"></i>
                                    <p>No Audio Uploaded</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Information Grid -->
                <div class="info-grid">
                    <!-- Left Column -->
                    <div class="info-card">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-folder"></i>
                                Category Name
                            </div>
                            <div class="info-value">{{ $category->name ?? 'N/A' }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-heading"></i>
                                Title
                            </div>
                            <div class="info-value">{{ $category->title ?? 'N/A' }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-calendar-alt"></i>
                                Date
                            </div>
                            <div class="info-value-small">
                                {{ $category->created_at ? $category->created_at->format('d M Y') : 'N/A' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-toggle-on"></i>
                                Status
                            </div>
                            <div class="mt-2">
                                @if($category->status == 'active')
                                    <span class="status-badge badge-active-gradient">
                                        <i class="fas fa-check-circle"></i>
                                        Active
                                    </span>
                                @elseif($category->status == 'inactive')
                                    <span class="status-badge badge-inactive-gradient">
                                        <i class="fas fa-times-circle"></i>
                                        Inactive
                                    </span>
                                @else
                                    <span class="status-badge badge-pending-gradient">
                                        <i class="fas fa-clock"></i>
                                        Pending
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="info-card">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-search"></i>
                                SEO Title
                            </div>
                            <div class="info-value-small">{{ $category->seo_title ?? 'N/A' }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-key"></i>
                                SEO Keywords
                            </div>
                            <div class="info-value-small">{{ $category->seo_keywords ?? 'N/A' }}</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-tags"></i>
                                Tags
                            </div>
                            <div class="mt-2">
                                @if($category->tags)
                                    @foreach(json_decode($category->tags) as $tag)
                                        <span class="tag-badge">
                                            <i class="fas fa-tag"></i>
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description Sections -->
                <div class="description-card">
                    <div class="description-header">
                        <i class="fas fa-file-alt"></i>
                        Description
                    </div>
                    <div class="description-content">
                        {!! Illuminate\Support\Str::markdown($category->description) ?? '<p class="text-muted">N/A</p>' !!}
                    </div>
                </div>

                <div class="description-card">
                    <div class="description-header">
                        <i class="fas fa-search-plus"></i>
                        SEO Description
                    </div>
                    <div class="description-content">
                        {!! Illuminate\Support\Str::markdown($category->seo_description) ?? '<p class="text-muted">N/A</p>' !!}
                    </div>
                </div>

                <!-- Action Buttons -->
                <hr class="action-divider">
                <div class="action-buttons">
                    <a href="{{ route('category.index') }}" class="action-button back-button">
                        <i class="fas fa-arrow-left"></i>
                        Back to List
                    </a>
                    @if (Auth::user()->user_type !== 'superAdmin')
                        <a href="{{ route('category.edit', $category->id) }}" class="action-button edit-button">
                            <i class="fas fa-edit"></i>
                            Edit Category
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>


@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/easymde/easymde.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/ace-builds/ace.js') }}"></script>
    <script src="{{ asset('assets/plugins/ace-builds/theme-chaos.js') }}"></script>
@endpush

@push('custom-scripts')
    <script src="{{ asset('assets/js/tinymce.js') }}"></script>
    <script src="{{ asset('assets/js/easymde.js') }}"></script>
    <script src="{{ asset('assets/js/ace.js') }}"></script>
@endpush