@extends('Frontend.frontend-layout.app')

{{-- SEO IMPLEMENTATION START --}}
@php
    $page_title = 'Finance Advisory | Expert Financial Insights & Modern Education';
    $page_desc = 'Discover professional financial advisory, trending educational insights, and expert-led blogs. Stay informed with the latest stories from Finance Advisory.';

    // Prepare JSON-LD for Search Engines
    $ldJson = [
        "@context" => "https://schema.org",
        "@graph" => [
            [
                "@type" => "WebSite",
                "name" => "Finance Advisory",
                "url" => url('/'),
                "potentialAction" => [
                    "@type" => "SearchAction",
                    "target" => url('/') . "/search?q={search_term_string}",
                    "query-input" => "required name=search_term_string"
                ]
            ],
            [
                "@type" => "Organization",
                "name" => "Finance Advisory",
                "url" => url('/'),
                "logo" => asset('assets/images/others/finance-advisory-logo.png'),
                "sameAs" => [
                    "https://facebook.com/financeadvisory",
                    "https://twitter.com/financeadvisory",
                    "https://linkedin.com/company/financeadvisory"
                ]
            ]
        ]
    ];
@endphp

@section('meta_title', $page_title)
@section('meta_description', $page_desc)
{{-- SEO IMPLEMENTATION END --}}

@push('plugin-styles')
    <link href="{{ asset('assets/plugins/select2/select2.min.css') }}" rel="stylesheet" />
@endpush

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0dcaf0);
        --secondary-gradient: linear-gradient(135deg, #f97316, #facc15);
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
        width: 400px;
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

    /* slide */
    .marquee {
        display: flex;
        gap: 1rem;
        animation: marquee 30s linear infinite;
    }

    .marquee:hover {
        animation-play-state: paused;
    }

    @keyframes marquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    @media (max-width: 768px) {
        .marquee {
            animation-duration: 8s;
        }
    }

    @media (max-width: 480px) {
        .marquee {
            animation-duration: 5s;
        }
    }
</style>

@section('content')

    <!--  Section Category + Post Latest one display  start-->
    <section class="py-10 mt-12 bg-gray-50">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-[150px]">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Category Section --}}
                @foreach($categories as $category)
                    <div class="lg:col-span-2">
                        <div
                            class="relative h-72 sm:h-96 md:h-[500px] lg:h-[670px] rounded-lg overflow-hidden group cursor-pointer">
                            @if($category->image_path && file_exists(public_path('assets/category/image/' . $category->image_path)))
                                <img src="{{ asset('assets/category/image/' . $category->image_path) }}"
                                    alt="{{ $category->title ?? 'Featured Category' }}"
                                    style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <div class="flex flex-column items-center justify-center bg-gray-300" style="height:100%;">
                                    <i class="fas fa-image fa-3x text-white/60 mt-5"></i>
                                    <p class="mt-2 text-white/60">No Image Uploaded</p>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 lg:p-8 group">
                                {{-- Changed to h1 for SEO focus --}}
                                <h1
                                    class="transition-transform duration-500 group-hover:text-[#0dcaf0] text-white text-2xl sm:text-3xl md:text-4xl font-bold leading-tight mb-2 sm:mb-4">
                                    {{ $category->title }}
                                </h1>
                                <div class="flex items-center text-white/80 text-xs sm:text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($category->created_at)->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Blogs Sidebar --}}
                    <div class="lg:col-span-1">
                        <div class="flex border-b border-gray-200 mb-4 sm:mb-6">
                            <button
                                class="px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base font-medium text-gray-900 border-b-2 border-gray-900 flex items-center">
                                <span class="mr-2">⭐</span>
                                Recent Posts
                            </button>
                        </div>
                        <div>
                          @foreach($category->blogs()->latest()->take(5)->get() as $key => $blog)
                                <a href="{{ route('frontend.show', $blog->slug) }}"
                                    class="flex gap-3 sm:gap-4 group cursor-pointer transition-shadow hover:shadow-lg rounded-lg p-2 sm:p-3 hover:bg-gray-50">

                                    <div class="relative flex-shrink-0">
                                        <span
                                            class="absolute -top-2 -left-2 bg-black text-white text-xs sm:text-sm font-bold w-5 h-5 sm:w-6 sm:h-6 flex items-center justify-center rounded z-10 transition-transform duration-500 group-hover:text-[#0dcaf0] group-hover:scale-105">
                                            {{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>

                                        @if($blog->image_path && file_exists(public_path('assets/blog/image/' . $blog->image_path)))
                                            <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}" alt="{{ $blog->title }}"
                                                class="w-16 h-16 sm:w-20 sm:h-20 rounded object-cover transition-transform duration-500 group-hover:scale-105">
                                        @else
                                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-200 rounded flex items-center justify-center">
                                                <i class="fas fa-image fa-2x text-gray-400"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <p
                                            class="text-xs sm:text-sm text-gray-500 uppercase tracking-wide mb-1 group-hover:text-[#0dcaf0]">
                                            {{ $category->name }}
                                        </p>

                                        <h3
                                            class="text-sm sm:text-base font-semibold text-gray-900 leading-tight mb-1 sm:mb-2 group-hover:text-gray-600 transition-colors line-clamp-2">
                                            {{ $blog->title }}
                                        </h3>

                                        <div class="flex items-center text-xs sm:text-sm text-gray-400">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>{{ \Carbon\Carbon::parse($blog->blog_date)->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Each User Display latest blogs --}}
    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @foreach($users as $user)
                <h2 class="text-2xl font-bold mb-6">{{ $user->name }}'s Published Insights</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($user->blogs as $blog)
                        <a href="{{ route('frontend.show', $blog->slug) }}"
                            class="group block bg-white rounded-sm overflow-hidden shadow-sm hover:shadow-2xl transition-transform duration-500 hover:-translate-y-1">

                            <div class="relative h-48 overflow-hidden">
                                @if($blog->image_path && file_exists(public_path('assets/blog/image/' . $blog->image_path)))
                                    <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}" alt="{{ $blog->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="flex items-center justify-center w-full h-full bg-gray-200">
                                        <i class="fas fa-image fa-2x text-gray-400"></i>
                                    </div>
                                @endif

                                @if(\Carbon\Carbon::parse($blog->created_at)->diffInDays() <= 7)
                                    <span
                                        class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm transform duration-700 group-hover:scale-125 text-[#0dcaf0] text-xs font-bold px-3 py-1 rounded-full">NEW</span>
                                @endif
                            </div>

                            <div class="p-5 space-y-3">
                                <div class="flex items-center gap-2 mb-2 text-xs sm:text-sm text-gray-500">
                                    <span class="flex items-center text-[10px] gap-1 font-bold text-white bg-[#0dcaf0] px-2 py-0.5 rounded uppercase">
                                        <i class="fas fa-folder"></i> {{ $blog->category->name ?? 'Finance' }}
                                    </span>
                                    <span>•</span>
                                    <span class="flex items-center gap-1 text-xs text-gray-400">
                                        <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($blog->created_at)->diffForHumans() }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-[#0dcaf0] transition-colors line-clamp-2 mb-2 leading-snug">
                                    {{ $blog->title }}
                                </h3>

                                <div class="text-sm text-gray-600 line-clamp-2">
                                    {!! \Illuminate\Support\Str::limit(strip_tags($blog->short_description), 100) !!}
                                </div>

                                <div class="flex items-center justify-between mt-3 group">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $user && $user->profile_photo && file_exists(public_path('userimages/' . $user->profile_photo)) ? asset('userimages/' . $user->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0dcaf0&color=fff' }}"
                                            alt="{{ $user->name }}"
                                            class="w-8 h-8 rounded-full group-hover:scale-125 transform duration-500">
                                        <span
                                            class="text-xs font-semibold text-gray-700">{{ $user->name }}</span>
                                    </div>
                                    <span class="text-xs flex items-center gap-1 text-gray-500 font-bold uppercase">
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ \Carbon\Carbon::parse($blog->blog_date)->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    {{-- Blogs Slider Start --}}
    <section class="relative py-12 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 text-center">
            <h2 class="text-2xl font-semibold text-gray-900 tracking-tight">Explore Trending Blogs</h2>
            <p class="text-sm text-gray-500 mt-1">Discover the latest stories, insights, and updates shared by our
                community.</p>
        </div>

        @php $category = $categories->first(); @endphp
        @if($category && $category->blogs->count())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 overflow-hidden">
                <div class="flex gap-4 marquee">
                    @foreach($category->blogs as $blog)
                        <a href="{{ route('frontend.show', $blog->slug) }}"
                            class="flex-shrink-0 w-[300px] bg-white rounded-sm shadow-sm flex flex-col">
                            <div class="h-44 overflow-hidden rounded-t-xl">
                                @if($blog->image_path && file_exists(public_path('assets/blog/image/' . $blog->image_path)))
                                    <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}" class="w-full h-full object-cover"
                                        alt="{{ $blog->title }}">
                                @else
                                    <div class="h-44 bg-gray-200 flex items-center justify-center"><i
                                            class="fas fa-image text-gray-400 text-3xl"></i></div>
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-center space-y-2 text-center group">
                                <h3 class="text-sm font-medium text-gray-900 line-clamp-2">{{ $blog->title }}</h3>
                                <div class="flex justify-center space-x-3 mt-2 text-gray-500 text-xs">
                                    <span class="flex items-center gap-1 bg-gray-100 px-2 py-1 rounded-full"><i
                                            class="fas fa-eye"></i> {{ $blog->views ?? 0 }}</span>
                                    <span class="flex items-center gap-1 bg-pink-100 px-2 py-1 rounded-full"><i
                                            class="fas fa-heart"></i> {{ $blog->likes ?? 0 }}</span>
                                    <span class="flex items-center gap-1 bg-green-100 px-2 py-1 rounded-full"><i
                                            class="fas fa-share"></i> {{ $blog->shares ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                    {{-- Duplicate for marquee --}}
                    @foreach($category->blogs as $blog)
                        <a href="{{ route('frontend.show', $blog->slug) }}"
                            class="flex-shrink-0 w-[300px] bg-white rounded-sm shadow-sm flex flex-col">
                            <div class="h-44 overflow-hidden rounded-t-xl">
                                @if($blog->image_path && file_exists(public_path('assets/blog/image/' . $blog->image_path)))
                                    <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}" class="w-full h-full object-cover"
                                        alt="{{ $blog->title }}">
                                @else
                                    <div class="h-44 bg-gray-200 flex items-center justify-center"><i
                                            class="fas fa-image text-gray-400 text-3xl"></i></div>
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-center space-y-2 text-center group">
                                <h3 class="text-sm font-medium text-gray-900 line-clamp-2">{{ $blog->title }}</h3>
                                <div class="flex justify-center space-x-3 mt-2 text-gray-500 text-xs">
                                    <span class="flex items-center gap-1 bg-gray-100 px-2 py-1 rounded-full"><i
                                            class="fas fa-eye"></i> {{ $blog->views ?? 0 }}</span>
                                    <span class="flex items-center gap-1 bg-pink-100 px-2 py-1 rounded-full"><i
                                            class="fas fa-heart"></i> {{ $blog->likes ?? 0 }}</span>
                                    <span class="flex items-center gap-1 bg-green-100 px-2 py-1 rounded-full"><i
                                            class="fas fa-share"></i> {{ $blog->shares ?? 0 }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <!-- Subscription Plans -->
    <section class="py-12" id="subscriptions">
        <div class="text-center mb-5 py-6">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">Find the Perfect Plan for Your Growth</h2>
            <p class="text-gray-600 text-lg sm:text-xl">Flexible, transparent pricing designed to scale with your goals.</p>
        </div>
        <div class="subscription-container">
            @foreach($subscriptions as $subscription)
                @php
                    $start = \Carbon\Carbon::parse($subscription->start_date);
                    $end = \Carbon\Carbon::parse($subscription->end_date);
                    $durationDays = $start->diffInDays($end) + 1;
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
                                    @foreach($lis as $li)<li>{!! $li->nodeValue !!}</li>@endforeach
                                </ul>
                            @else
                                <p>{!! $subscription->description !!}</p>
                            @endif
                        @else
                            <p>N/A</p>
                        @endif
                        <a href="{{ route('login') }}" class="subscription-btn text-center">Subscribe Now →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script type="application/ld+json">
    {!! json_encode($ldJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush