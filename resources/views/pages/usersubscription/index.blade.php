@extends('layout.master')

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" />
@endpush

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0dcaf0);
        /* Info / 70% */
        --secondary-gradient: linear-gradient(135deg, #f97316, #facc15);
        /* Other / 30% */
        --primary-color: #0dcaf0;
        --soft-bg: #0dcaf0;
    }

    /* Container */
    .subscription-container {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
        justify-content: center;
        padding: 40px 20px;
        width: 100%;
    }

    /* Card */
    .subscription-card {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 15px;
        width: 350px;
        height: auto;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(79, 70, 229, 0.15);
        transition: all 0.35s ease;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .subscription-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(79, 70, 229, .12), transparent 60%);
        pointer-events: none;
    }

    .subscription-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 30px 60px rgba(79, 70, 229, 0.25);
    }

    /* Header */
    .subscription-header {
        background: var(--primary-gradient);
        padding: 55px 30px 45px;
        text-align: center;
        color: white;
        position: relative;
    }

    /* Price */
    .subscription-price {
        background: rgba(255, 255, 255, 0.95);
        color: var(--primary-color);
        display: inline-block;
        padding: 10px 22px;
        border-radius: 999px;
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
    }

    /* Name & Duration */
    .subscription-name {
        font-size: 18px;
        font-weight: 600;
        letter-spacing: 1px;
        margin-bottom: 4px;
        text-transform: uppercase;
    }

    .subscription-duration {
        font-size: 11px;
        opacity: 0.9;
        letter-spacing: 0.5px;
    }

    /* Body */
    .subscription-body {
        padding: 30px 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* Features */
    .subscription-features {
        list-style: none;
        margin-bottom: 30px;
        flex: 1;
    }

    .subscription-features li {
        padding: 14px 0;
        font-size: 13px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .subscription-features li::before {
        content: '✓';
        width: 20px;
        height: 20px;
        background: var(--soft-bg);
        color: white;
        border-radius: 50%;
        font-size: 12px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Button */
    .subscription-btn {
        width: 100%;
        padding: 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1px;
        cursor: pointer;
        text-transform: uppercase;
        border: none;
        background: var(--primary-gradient);
        color: white;
        transition: all 0.3s ease;
    }

    .subscription-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .subscription-container {
            gap: 20px;
        }

        .subscription-card {
            width: 100%;
            max-width: 350px;
        }
    }
</style>

@section('content')

    <h3>Pick the Plan That Fits You</h3>
    <div id="subscription-cards" class="subscription-container">

        @foreach($subscriptions as $subscription)
            @php
                $start = \Carbon\Carbon::parse($subscription->start_date);
                $end = \Carbon\Carbon::parse($subscription->end_date);
                $durationDays = $start->diffInDays($end) + 1; // include start & end
            @endphp

            <div class="subscription-card">
                <div class="subscription-header">
                    <div class="subscription-price">${{ number_format($subscription->price, 0) }}</div>
                    <div class="subscription-name">{{ $subscription->title }}</div>
                    <div class="subscription-duration">{{ $durationDays }} DAYS</div>
                </div>

                <div class="subscription-body">
                    @if(!empty($subscription->description))
                        @php
                            $descriptionHtml = Illuminate\Support\Str::markdown($subscription->description);

                            $doc = new \DOMDocument();
                            libxml_use_internal_errors(true);
                            $doc->loadHTML('<html><body>' . $descriptionHtml . '</body></html>');
                            libxml_clear_errors();

                            $lis = $doc->getElementsByTagName('li');
                        @endphp

                        @if($lis->length)
                            <ul class="subscription-features">
                                @foreach($lis as $li)
                                    <li>{!! $li->nodeValue !!}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>{!! $subscription->description !!}</p>
                        @endif
                    @else
                        <p>N/A</p>
                    @endif

                    <button class="subscription-btn" onclick="subscribeNow({{ $subscription->id }})">
                        Subscribe Now →
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <div id="subscription-table" class="row" style="display: none;">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Start date</th>
                                    <th>End date</th>
                                    <th>Duration</th>
                                    <th>Price (USD)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="subscriptions-tbody">
                                <!-- Filled dynamically after subscription -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- error message --}}

    <div id="subscription-toast"
        style="display: none; position: fixed; bottom: 20px; right: 20px; padding: 12px 24px; color: white; border-radius: 8px; z-index: 9999; font-weight: bold; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
    </div>

@endsection

@push('plugin-scripts')
    <script src="{{ asset('assets/plugins/datatables-net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-net-bs5/dataTables.bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/sweet-alert.js') }}"></script>

    {{--
    <script>
        function subscribeNow(subscriptionId) {
            fetch('/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ subscription_id: subscriptionId })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Redirect to subscription table page
                        window.location.href = data.redirect;
                    } else {
                        showToast(data.message, '#f87171');
                    }
                })
                .catch(err => showToast('Something went wrong!', '#f87171'));
        }

        function showToast(message, bgColor = '#4ade80') {
            const toast = document.getElementById('subscription-toast');
            toast.innerText = message;
            toast.style.background = bgColor;
            toast.style.display = 'block';
            setTimeout(() => { toast.style.display = 'none'; }, 3000);
        }

    </script> --}}


    <script>
        function subscribeNow(subscriptionId) {
            // Disable click to prevent double submission
            const btn = event.target;
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Processing...';

            fetch('/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ subscription_id: subscriptionId })
            })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) {
                        // This catches the 500 error and pulls the "message" we sent from the controller
                        throw new Error(data.message || 'Something went wrong');
                    }
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        showToast(data.message, '#4ade80');
                        window.location.href = data.redirect;
                    } else {
                        showToast(data.message, '#f87171');
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    showToast(err.message, '#f87171');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerText = originalText;
                });
        }

        function showToast(message, bgColor = '#4ade80') {
            const toast = document.getElementById('subscription-toast');
            if (toast) {
                toast.innerText = message;
                toast.style.background = bgColor;
                toast.style.display = 'block';
                setTimeout(() => { toast.style.display = 'none'; }, 5000);
            } else {
                alert(message);
            }
        }
    </script>


@endpush