@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
@endpush
<style>
    .dashboard-container {
        max-width: 1850px;
        margin: 0 auto;
    }

    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h3 {
        color: #2d3748;
        font-size: 26px;
        font-weight: 500;
    }

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .stat-card {
        position: relative;
        border-radius: 12px;
        padding: 24px 20px;
        color: white;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 140px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    /* Background patterns */
    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        z-index: 0;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 150px;
        height: 150px;
        background: rgba(0, 0, 0, 0.05);
        border-radius: 50%;
        z-index: 0;
    }

    /* Card content */
    .card-header {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .card-label {
        font-size: 13px;
        font-weight: 500;
        opacity: 0.95;
        letter-spacing: 0.3px;
        text-transform: capitalize;
    }

    .card-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center !important;
        justify-content: center !important;
        backdrop-filter: blur(10px);
        color: #2d3748;
    }

    .card-icon i {
        font-size: 22px;
        margin-top: 15px;
    }

    .card-footer {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .card-value {
        font-size: 36px;
        font-weight: 700;
        line-height: 1;
    }

    .view-link {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        opacity: 0.9;
        font-weight: 500;
        transition: gap 0.3s ease;
    }

    .stat-card:hover .view-link {
        gap: 8px;
    }

    .view-link i {
        font-size: 10px;
    }


    @media (max-width: 1200px) {
        .cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .cards-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .stat-card {
            min-height: 130px;
            padding: 20px 16px;
        }

        .card-value {
            font-size: 30px;
        }

        .card-icon {
            width: 40px;
            height: 40px;
        }

        .card-icon i {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .cards-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-header h3 {
            font-size: 22px;
        }
    }

    .post-inline-stats {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-top: 8px;
        color: #fff;
        font-size: 13px;
    }

    .post-inline-stats span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .post-inline-stats small {
        font-size: 11px;
        opacity: 0.85;
    }

    .post-inline-stats strong {
        font-size: 16px;
        font-weight: 700;
    }

    .post-inline-stats .divider {
        opacity: 0.6;
    }
    /* Force the inline stats to always display like desktop */
.stat-card.bg-info .post-inline-stats {
    display: flex !important; /* always show */
    flex-wrap: nowrap;        /* keep items in a row */
    gap: 6px;
    margin-top: 8px;
    color: #2d3748; /* dark color to match text */
    font-size: 13px;
}

/* Prevent small screens from changing stats layout */
@media (max-width: 768px) {
    .stat-card.bg-info .post-inline-stats {
        font-size: 9px;   /* same as desktop */
        gap: 3px;
    }
    .stat-card.bg-info .post-inline-stats small {
        font-size: 10px;
    }
    .stat-card.bg-info .post-inline-stats strong {
        font-size: 11px;
    }
}

</style>

@section('content')

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h3>Welcome to the {{ auth()->user()->name }} Dashboard</h3>
        </div>

        <div class="cards-grid">
            <!-- Categories Card -->
            <a href="{{ route('category.index') }}" class="stat-card bg-info">
                <div class="card-header">
                    <div class="card-label text-dark">CATEGORIES</div>
                    <div class="card-icon bg-white">
                        <i class="fa-solid fa-folder  text-dark"></i>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-value text-dark">{{ $categoryTotal }}</div>
                    <div class="view-link text-dark">
                        View Info <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Subcategories Card -->
            <a href="{{ route('user.subscription.table') }}" class="stat-card bg-info">
                <div class="card-header">
                    <div class="card-label text-dark">SUBSCRIPTIONS</div>
                    <div class="card-icon bg-white">
                        <i class="fa-solid fa-crown text-dark"></i>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="card-value text-dark">{{ $subscriptionTotal }}</div>

                    {{-- here display --}}
                    <div class="post-inline-stats  sm:hidden">
                        <span class="text-dark">
                            <small>Allowed Posts</small>
                            <strong>{{ $totalNoPosts }}</strong>
                        </span>

                        <span class="divider">|</span>

                        <span class="text-dark">
                            <small>Posted</small>
                            <strong>{{ $usedPosts }}</strong>
                        </span>

                        <span class="divider">|</span>

                        <span class="text-dark">
                            <small>Remaining</small>
                            <strong>{{ $remainingPosts }}</strong>
                        </span>
                    </div>


                    <div class="view-link mt-2 text-dark">
                        View Info <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>


            <!-- Total Posts Card -->
            <a href="{{ route('blogs.index') }}" class="stat-card  bg-info">
                <div class="card-header">
                    <div class="card-label text-dark">POSTS</div>
                    <div class="card-icon bg-white">
                        <i class="fa-solid fa-file-alt text-dark"></i>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-value text-dark">{{ $blogsTotal }}</div>
                    <div class="view-link text-dark">
                        View Info <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Services/Approved Posts Card -->
            <a href="{{ route('blogs.index') }}" class="stat-card  bg-info">
                <div class="card-header">
                    <div class="card-label text-dark">APPROVED POSTS</div>
                    <div class="card-icon bg-white">
                        <i class="fa-solid fa-check-circle text-dark"></i>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-value text-dark">{{ $approvedPosts }}</div>
                    <div class="view-link text-dark">
                        View Info <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Pending Posts Card -->
            <a href="{{ route('blogs.index') }}" class="stat-card  bg-info">
                <div class="card-header">
                    <div class="card-label text-dark">PENDING POSTS</div>
                    <div class="card-icon bg-white">
                        <i class="fa-solid fa-clock text-dark"></i>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-value text-dark">{{ $pendingPosts }}</div>
                    <div class="view-link text-dark">
                        View Info <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>

            <!-- Rejected Posts Card -->
            <a href="{{ route('blogs.index') }}" class="stat-card  bg-info">
                <div class="card-header">
                    <div class="card-label text-dark">REJECTED POSTS</div>
                    <div class="card-icon bg-white">
                        <i class="fa-solid fa-times-circle text-dark"></i>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-value text-dark">{{ $rejectedPosts }}</div>
                    <div class="view-link text-dark">
                        View Info <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- charts --}}

    <div class="row mt-5">
        <div class="col-xl-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-dark">Post chart</h6>
                    <div id="apexArea"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-dark">Post chart</h6>
                    <div id="apexPie"></div>
                </div>
                <!-- Totals below chart -->
                <div class="d-flex justify-content-around mb-2">
                    <div class="text-center">
                        <div><strong>Approved Posts:</strong> <span id="approvedTotal">{{ $approvedPosts }}</span></div>
                    </div>
                    <div class="text-center">
                        <div><strong>Rejected Posts:</strong> <span id="rejectedTotal">{{ $rejectedPosts }}</span></div>
                    </div>
                    <div class="text-center">
                        <div><strong>Pending Posts:</strong> <span id="pendingTotal">{{ $pendingPosts }}</span></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
@endpush

@push('custom-scripts')

    <script>
        var approvedPosts = @json($approvedPosts);
        var rejectedPosts = @json($rejectedPosts);
        var pendingPosts = @json($pendingPosts);

        // STANDARD STATUS COLORS ONLY
        var statusColors = [
            "#198754", // Green - Approved
            "#dc3545", // Red - Rejected
            "#0dcaf0"  // Yellow - Pending
        ];

        var fontFamily = "'Roboto', Helvetica, sans-serif";

        // --------------------- Area Chart ---------------------
        if ($('#apexArea').length) {

            function getLast7DaysData(value) {
                var data = [];
                for (var i = 6; i >= 0; i--) {
                    var date = new Date();
                    date.setDate(date.getDate() - i);
                    data.push([date.getTime(), value]);
                }
                return data;
            }

            var areaOptions = {
                chart: {
                    type: "area",
                    height: 300,
                    stacked: true,
                    toolbar: { show: false }
                },
                colors: statusColors,
                stroke: { curve: "smooth", width: 3 },
                dataLabels: { enabled: false },
                series: [
                    { name: 'Approved Posts', data: getLast7DaysData(approvedPosts) },
                    { name: 'Rejected Posts', data: getLast7DaysData(rejectedPosts) },
                    { name: 'Pending Posts', data: getLast7DaysData(pendingPosts) }
                ],
                xaxis: {
                    type: "datetime",
                    labels: { format: "dd MMM" }
                },
                yaxis: { min: 0, tickAmount: 4 },
                fill: {
                    type: 'solid',
                    opacity: [0.4, 0.35, 0.35]
                },
                legend: {
                    show: true,
                    position: "top",
                    horizontalAlign: 'center',
                    fontFamily: fontFamily
                }
            };

            new ApexCharts(document.querySelector("#apexArea"), areaOptions).render();
        }

        // --------------------- Pie Chart ---------------------
        if ($('#apexPie').length) {

            var pieOptions = {
                chart: {
                    height: 300,
                    type: "pie",
                    toolbar: { show: false }
                },
                colors: statusColors,
                dataLabels: { enabled: false },
                legend: {
                    show: true,
                    position: "top",
                    horizontalAlign: 'center',
                    fontFamily: fontFamily
                },
                series: [approvedPosts, rejectedPosts, pendingPosts],
                labels: ['Approved Posts', 'Rejected Posts', 'Pending Posts']
            };

            new ApexCharts(document.querySelector("#apexPie"), pieOptions).render();
        }
    </script>


@endpush