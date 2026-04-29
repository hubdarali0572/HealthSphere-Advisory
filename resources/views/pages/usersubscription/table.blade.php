@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.css') }}" rel="stylesheet" />
@endpush
@push('plugin-styles')
    <link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" />
@endpush


@section('content')
    @include('includes.messages')

    <div class="d-flex flex-row justify-content-between align-items-center mb-2 gap-3">
        <div>
            <h4 class="m-0">Subscribed Plans</h4>
        </div>
        <div>
            <a href="{{ route('subscriptions.upgrade') }}" class="btn btn-sm text-dark px-4 py-2 bg-info"
                style="border-radius: 50px;">
                <i class="fas fa-arrow-circle-up"></i> <strong>Upgrade Plan</strong>
            </a>

        </div>
    </div>
    <div class="dashboard-row">
        <!-- Total Subscription -->
        <div class="stat-card bg-info glow-purple text-dark">
            <i class="fa-solid fa-crown"></i>
            <i class="fa-solid fa-crown icon-bg"></i>
            <h6>Total Subscriptions</h6>
            <h3>{{ $userSubscriptionTotal }}</h3>
        </div>

        <!-- Total Posts -->
        <div class="stat-card glow-blue view-btn-gradient text-dark">
            <i class="fa-solid fa-file-lines"></i>
            <i class="fa-solid fa-file-lines icon-bg"></i>
            <h6>Allowed Posts</h6>
            <h3>{{ $totalAllowedPosts }}</h3>
        </div>

        <!-- Used Posts -->
        <div class="stat-card bg-info glow-orange  text-dark">
            <i class="fa-solid fa-chart-line"></i>
            <i class="fa-solid fa-chart-line icon-bg"></i>
            <h6>Posted</h6>
            <h3>{{ $usedPosts }}</h3>
        </div>

        <!-- Remaining Posts -->
        <div class="stat-card view-btn-gradient glow-green text-dark">
            <i class="fa-solid fa-hourglass-half"></i>
            <i class="fa-solid fa-hourglass-half icon-bg"></i>
            <h6>Remaining</h6>
            <h3>{{ $remainingPosts }}</h3>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Duration</th>
                                    <th>Price (USD)</th>
                                    <th>No of Posts</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $today = \Carbon\Carbon::today(); @endphp
                                @foreach($userSubscriptions as $sub)
                                    <tr class="table-row-hover">
                                        <td>
                                            <span class="gradient-badge view-btn-gradient text-dark">
                                                <i class="fas fa-crown me-1" style="font-size:0.85rem;"></i>
                                                {{ $sub->subscription->title ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="gradient-badge bg-info text-dark">
                                                <i class="fas fa-calendar-alt me-1" style="font-size:0.85rem;"></i>
                                                {{ $sub->start_date->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="gradient-badge bg-info text-dark">
                                                <i class="fas fa-calendar-check me-1" style="font-size:0.85rem;"></i>
                                                {{ $sub->end_date->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="gradient-badge bg-info text-dark">
                                                {{ max(0, $sub->start_date->diffInDays($sub->end_date) + 1) }}
                                                Days
                                            </span>
                                        </td>
                                        <td>
                                            <span class="gradient-badge view-btn-gradient text-dark">
                                                {{ $sub->price }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="gradient-badge bg-info text-dark">
                                                {{ $sub->subscription->post_number ?? 0 }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($today->gt($sub->end_date) || $sub->start_date->gt($sub->end_date))
                                                <span class="gradient-badge  view-btn-gradient reject-btn text-dark">
                                                    <i class="fas fa-times-circle me-1" style="font-size:0.75rem;"></i>
                                                    Expired
                                                </span>
                                            @elseif($sub->status === 'active')
                                                <span class="gradient-badge view-btn-gradient text-dark">
                                                    <i class="fas fa-check-circle me-1" style="font-size:0.75rem;"></i>
                                                    Active
                                                </span>
                                            @else
                                                <span class="gradient-badge view-btn-gradient text-dark">
                                                    <i class="fas fa-minus-circle me-1" style="font-size:0.75rem;"></i>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($today->gt($sub->end_date) || $sub->start_date->gt($sub->end_date))
                                                <form action="{{ route('subscriptions.renew', $sub->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary">Renew</button>
                                                </form>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

<script src="{{ asset('assets/js/sweet-alert.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.js') }}"></script>

@endpush

@push('plugin-scripts')
    <script src="{{ asset('assets/js/data-table.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>

    <script src="{{ asset('assets/js/sweet-alert.js') }}"></script>

@endpush