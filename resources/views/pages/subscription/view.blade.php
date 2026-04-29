@extends('layout.master')
@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/easymde/easymde.min.css') }}" rel="stylesheet" />

@endpush
@php
    use Carbon\Carbon;

    $start = Carbon::parse($subscription->start_date);
    $end = Carbon::parse($subscription->end_date);
    $durationDays = $start->diffInDays($end) + 1; // include both start & end
@endphp

@section('content')
    @include('includes.messages')
    <nav class="page-breadcrumb mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center">
            <i class="fas fa-crown me-2 text-warning"></i>
            Subscription Details
        </h4>
    </nav>

    <div class="row">
        <div class="col-12">
            <!-- Subscription Header -->
            <div class="profile-header mb-4">
                <div class="profile-banner bg-info"></div>
                <div class="profile-content text-center">
                    <!-- User Image -->
                    <div class="profile-image-wrapper mb-3">
                        @if($subscription->user && $subscription->user->profile_photo && file_exists(public_path('userimages/' . $subscription->user->profile_photo)))
                            <img src="{{ asset('userimages/' . $subscription->user->profile_photo) }}"
                                alt="{{ $subscription->user->name }}" class="profile-image">
                        @else
                            <div class="profile-image placeholder">
                                <i class="fas fa-user-circle"></i>
                            </div>
                        @endif
                        <div class="status-indicator {{ $subscription->is_active ? 'active' : 'inactive' }}"></div>
                    </div>

                    <h2 class="profile-name">{{ $subscription->user->name ?? 'N/A' }}</h2>
                    <p class="profile-role">
                        <i class="fas fa-shield-alt"></i>
                        {{ ucfirst($subscription->user->user_type ?? 'User') }}
                    </p>

                    <!-- Subscription Status -->
                    <span class="status-badge {{ $subscription->is_active ? 'active' : 'inactive' }} mt-2">
                        <i class="fas fa-{{ $subscription->is_active ? 'check-circle' : 'times-circle' }}"></i>
                        {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>

            <!-- Info Grid -->
            <div class="info-grid">
                <!-- Subscription Info -->
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h5 class="card-title">{{ $subscription->title ?? 'Subscription Title' }}</h5>
                    </div>


                    <div class="subscription-stats d-flex gap-3 mt-3">
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="stat-label">Start Date</div>
                            <div class="stat-value">
                                {{ $subscription->start_date ? \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') : '-' }}
                            </div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                            <div class="stat-label">Expire Date</div>
                            <div class="stat-value">
                                {{ $subscription->end_date ? \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') : '-' }}
                            </div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-clock"></i></div>
                            <div class="stat-label">Duration</div>
                            <div class="stat-value">{{ $subscription->start_date->diffInDays($subscription->end_date) + 1 }}
                                Days</div>
                        </div>
                    </div>

                    <div class="mt-3 text-center">
                        <span class="status-badge {{ $subscription->is_active ? 'active' : 'inactive' }}">
                            <i class="fas fa-{{ $subscription->is_active ? 'check-circle' : 'times-circle' }}"></i>
                            {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                <!-- Price & Posts Card -->
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon"><i class="fas fa-dollar-sign"></i></div>
                        <h5 class="card-title">Subscription Info</h5>
                    </div>

                    <div class="info-item">
                        <div class="info-item-header">
                            <div class="info-icon"><i class="fas fa-dollar-sign"></i></div>
                            <div>
                                <div class="info-label">Price</div>
                                <div class="info-value text-success fw-bold fs-5">
                                    ${{ number_format($subscription->price, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-header">
                            <div class="info-icon"><i class="fas fa-pencil-alt"></i></div>
                            <div>
                                <div class="info-label">Posts Limit</div>
                                <div class="info-value">{{ $subscription->post_number ?? 0 }} Posts</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Description Card -->
            <div class="description-card mt-4 ">
                <h5 class="fw-bold mb-2 ms-3 mt-2"><i class="fas fa-align-left me-2"></i> Description</h5>
                <div class="text-secondary fs-6" style="line-height:1.7;">
                    {!! Illuminate\Support\Str::markdown($subscription->description) ?? 'N/A' !!}
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-bar mt-4 gap-3">
                <a href="{{ route('subscriptions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="{{ route('subscriptions.edit', $subscription->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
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