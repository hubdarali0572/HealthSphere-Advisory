@extends('layout.master')

@section('content')
    @include('includes.messages')
  
    <nav class="page-breadcrumb mb-4">
        <h4 class="fw-bold text-dark d-flex align-items-center">
            <i class="fas fa-user-circle me-2 text-primary"></i>
            User Profile Details
        </h4>
    </nav>

    <div class="row">
        <div class="col-12">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-banner"></div>
                <div class="profile-content">
                    <div class="profile-image-wrapper">
                        @if($user->profile_photo && file_exists(public_path('userimages/' . $user->profile_photo)))
                            <img src="{{ asset('userimages/' . $user->profile_photo) }}" 
                                 alt="{{ $user->name }}"
                                 class="profile-image">
                            <div class="status-indicator {{ $user->status == 'active' ? 'active' : 'inactive' }}"></div>
                        @else
                            <div class="profile-image placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="status-indicator {{ $user->status == 'active' ? 'active' : 'inactive' }}"></div>
                        @endif
                    </div>
                    <h2 class="profile-name">{{ $user->name ?? 'N/A' }}</h2>
                    <p class="profile-role">
                        <i class="fas fa-shield-alt"></i>
                        {{ ucfirst($user->user_type) ?? 'User' }}
                    </p>
                </div>
            </div>

            <!-- Info Grid -->
            <div class="info-grid">
                <!-- Contact Information -->
                <div class="info-card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-address-card"></i>
                        </div>
                        <h5 class="card-title">Contact Information</h5>
                    </div>

                    <div class="info-item">
                        <div class="info-item-header">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <div class="info-label">Email Address</div>
                                <div class="info-value">{{ $user->email ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-header">
                            <div class="info-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <div class="info-label">Phone Number</div>
                                <div class="info-value">{{ $user->phone ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-header">
                            <div class="info-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <div class="info-label">Account Status</div>
                                <div class="info-value">
                                    <span class="status-badge {{ $user->status == 'active' ? 'active' : 'inactive' }}">
                                        <i class="fas fa-circle"></i>
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subscription Information -->
                @foreach($user->subscriptions as $sub)
                    <div class="info-card">
                        <div class="card-header">
                            <div class="card-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h5 class="card-title">{{ $sub->subscription->title ?? 'No Plan' }}</h5>
                        </div>

                        <div class="info-item">
                            <div class="info-item-header">
                                <div class="info-icon">
                                    <i class="fas fa-pencil-alt"></i>
                                </div>
                                <div style="flex: 1;">
                                    <div class="info-label">Posts Limit</div>
                                    <div class="info-value">{{ $sub->subscription->post_number ?? 0 }} Posts</div>
                                </div>
                            </div>
                            <div class="posts-badge">{{ $sub->subscription->post_number ?? 0 }} Posts Available</div>
                        </div>

                        <div class="subscription-stats">
                            <div class="stat-box">
                                <div class="stat-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="stat-label">Start Date</div>
                                <div class="stat-value">
                                    {{ $sub->start_date ? \Carbon\Carbon::parse($sub->start_date)->format('d M Y') : '-' }}
                                </div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="stat-label">Expire Date</div>
                                <div class="stat-value">
                                    {{ $sub->end_date ? \Carbon\Carbon::parse($sub->end_date)->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </div>

                        <div style="text-align: center; margin-top: 16px;">
                            <span class="status-badge 
                                @if($sub->status == 'active') active
                                @elseif($sub->status == 'expired') inactive
                                @else inactive @endif">
                                <i class="fas fa-{{ $sub->status == 'active' ? 'check-circle' : 'times-circle' }}"></i>
                                {{ ucfirst($sub->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach

                @if(!$user->subscriptions || !$user->subscriptions->count())
                    <div class="info-card" style="grid-column: 1 / -1;">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h6>No Subscriptions</h6>
                            <p>User has no subscription plans</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="action-bar mt-2">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to List
                </a>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i>
                    Edit Profile
                </a>
            </div>
        </div>
    </div>


@endsection