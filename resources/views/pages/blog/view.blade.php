@extends('layout.master')
@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/easymde/easymde.min.css') }}" rel="stylesheet" />

@endpush

@section('content')
    @include('includes.messages')
    <!-- BLOG DETAIL VIEW -->
    <nav class="page-breadcrumb">
        <h4 class="fw-bold text-dark">Detailed Blog Information</h4>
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
                                @if($blog->file_path && file_exists(public_path('assets/blog/video/' . $blog->file_path)))
                                    <video class="media-preview" controls>
                                        <source src="{{ asset('assets/blog/video/' . $blog->file_path) }}" type="video/mp4">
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
                                @if($blog->image_path && file_exists(public_path('assets/blog/image/' . $blog->image_path)))
                                    <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}" alt="Blog Image"
                                        class="media-preview">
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
                                @if($blog->audio_path && file_exists(public_path('assets/blog/audio/' . $blog->audio_path)))
                                    <div class="audio-wrapper">
                                        <i class="fas fa-music fa-3x"></i>
                                        <audio controls class="w-100">
                                            <source src="{{ asset('assets/blog/audio/' . $blog->audio_path) }}"
                                                type="audio/mpeg">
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
                                <div class="info-value">{{ $blog->category->name ?? 'N/A' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-layer-group"></i>
                                    SubCategory Name
                                </div>
                                <div class="info-value">{{ $blog->subcategory->name ?? 'N/A' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-user"></i>
                                    Author
                                </div>
                                <div class="info-value">{{ $blog->user->name ?? 'N/A' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-toggle-on"></i>
                                    Status
                                </div>
                                <div class="mt-2">
                                    @if($blog->status == 'approved')
                                        <span class="status-badge badge-active-gradient">
                                            <i class="fas fa-check-circle"></i>
                                            Approved
                                        </span>
                                    @elseif($blog->status == 'rejected')
                                        <span class="status-badge badge-inactive-gradient">
                                            <i class="fas fa-times-circle"></i>
                                            Rejected
                                        </span>
                                    @else
                                        <span class="status-badge badge-pending-gradient">
                                            <i class="fas fa-clock"></i>
                                            Pending
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Metrics Section: Views, Shares, Likes -->
                            <div class="info-item mt-3">
                                <div class="d-flex gap-3">
                                    <span class="status-badge badge-views-gradient text-white">
                                        <i class="fas fa-eye me-1"></i>
                                        {{ $blog->views ?? 0 }}
                                    </span>
                                    <span class="status-badge badge-shares-gradient text-white">
                                        <i class="fas fa-share-alt me-1"></i>
                                        {{ $blog->shares ?? 0 }}
                                    </span>
                                    <span class="status-badge badge-likes-gradient text-white">
                                        <i class="fas fa-heart me-1"></i>
                                        {{ $blog->likes ?? 0 }}
                                    </span>
                                </div>
                            </div>
                        </div>


                        <!-- Right Column -->
                        <div class="info-card">
                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-heading"></i>
                                    Blog Title
                                </div>
                                <div class="info-value">{{ $blog->title ?? 'N/A' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-link"></i>
                                    Slug
                                </div>
                                <div class="info-value-small">{{ $blog->slug ?? 'N/A' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Blog Date
                                </div>
                                <div class="info-value-small">{{ $blog->blog_date ?? 'N/A' }}</div>
                            </div>

                            <div class="info-item">
                                <div class="info-label">
                                    <i class="fas fa-tags"></i>
                                    Tags
                                </div>
                                <div class="mt-2">
                                    @if($blog->tags)
                                        @foreach(json_decode($blog->tags) as $tag)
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
                            Short Description
                        </div>
                        <div class="description-content">
                            {!! \Illuminate\Support\Str::markdown($blog->short_description) ?? '<p class="text-muted">N/A</p>' !!}
                        </div>
                    </div>

                    <div class="description-card">
                        <div class="description-header">
                            <i class="fas fa-file-alt"></i>
                            Content
                        </div>
                        <div class="description-content">
                            {!! \Illuminate\Support\Str::markdown($blog->content) ?? '<p class="text-muted">N/A</p>' !!}
                        </div>
                    </div>

                    <div class="description-card">
                        <div class="description-header">
                            <i class="fas fa-search-plus"></i>
                            SEO Description
                        </div>
                        <div class="description-content">
                            {!! \Illuminate\Support\Str::markdown($blog->seo_description) ?? '<p class="text-muted">N/A</p>' !!}
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <hr class="action-divider">
                    <div class="action-buttons">
                        <a href="{{ route('blogs.index') }}" class="action-button back-button">
                            <i class="fas fa-arrow-left"></i>
                            Back to List
                        </a>
                        @if (Auth::user()->user_type !== 'superAdmin')
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="action-button edit-button">
                                <i class="fas fa-edit"></i>
                                Edit Blog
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