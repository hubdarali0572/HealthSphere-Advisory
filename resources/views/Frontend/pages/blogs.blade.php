@extends('Frontend.frontend-layout.app')

@php
    $page_title = 'Finance Advisory | Professional Insights & Education Blogs';
    $page_desc = 'Dive into insightful articles, expert tips, and the latest trends in modern education and finance.';
    $share_img = asset('assets/images/others/finance-advisory-logo.png');
@endphp

@section('meta_title', $page_title)
@section('meta_description', $page_desc)
@section('meta_image', $share_img)

@section('content')
<div class="max-w-8xl mx-auto py-12 px-4 mt-[60px]">
    {{-- Header Section --}}
    <div class="text-center mb-12">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">Explore Our Latest Blogs</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Stay informed, inspired, and ahead in your learning journey with our expert-led articles.
        </p>
    </div>

    <section class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Loop 1: Grouped by Authors --}}
            @foreach($userBlogs as $user)
                <div class="mb-16">
                    <h2 class="text-2xl font-bold mb-6 border-l-4 border-[#0dcaf0] pl-4">
                        {{ $user->name }}'s Published Blogs
                    </h2>

                    <div x-data="{ showAll: false }">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-4">

                            {{-- Loop 2: Blogs for this user --}}
                            @foreach($user->blogs as $index => $blog)
                                <a href="{{ route('frontend.show', $blog->slug) }}" 
                                   class="group block"
                                   x-show="showAll || {{ $index }} < 6" 
                                   x-transition>
                                    <article class="relative flex flex-col bg-white rounded-lg shadow-md overflow-hidden h-full border border-gray-100 hover:shadow-xl transition-shadow duration-300">

                                        <!-- Blog Thumbnail -->
                                        <div class="relative h-56 overflow-hidden bg-gray-200">
                                            @if($blog->image_path)
                                                <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}"
                                                    alt="{{ $blog->title }}"
                                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                            @else
                                                <div class="flex items-center justify-center h-full">
                                                    <i class="fas fa-image text-gray-400 fa-3x"></i>
                                                </div>
                                            @endif

                                            @if($blog->created_at && \Carbon\Carbon::parse($blog->created_at)->diffInDays() <= 7)
                                                <span class="absolute top-3 right-3 bg-[#0dcaf0] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase shadow-sm">
                                                    NEW
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Content -->
                                        <div class="p-6 flex flex-col flex-1">
                                            <div class="flex items-center gap-2 mb-3">
                                                <span class="text-[10px] font-bold text-white bg-[#0dcaf0] px-2 py-0.5 rounded uppercase">
                                                    {{ $blog->category->name ?? 'Article' }}
                                                </span>
                                                <span class="text-xs text-gray-400">
                                                    {{ \Carbon\Carbon::parse($blog->created_at)->diffForHumans() }}
                                                </span>
                                            </div>

                                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-[#0dcaf0] transition-colors line-clamp-2 mb-2 leading-snug">
                                                {{ $blog->title }}
                                            </h3>

                                            <p class="text-sm text-gray-600 mb-6 line-clamp-3 leading-relaxed">
                                                {{ Str::limit(strip_tags($blog->short_description), 110) }}
                                            </p>

                                            <!-- Card Footer -->
                                            <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                                                <div class="flex items-center gap-2">
                                                    <img src="{{ ($user->profile_photo) ? asset('userimages/' . $user->profile_photo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=0dcaf0&color=fff' }}"
                                                        alt="{{ $user->name }}"
                                                        class="w-7 h-7 rounded-full object-cover border border-gray-200">
                                                    <span class="text-xs font-semibold text-gray-700">{{ $user->name }}</span>
                                                </div>
                                                <span class="text-[10px] text-gray-400 font-bold uppercase">
                                                    {{ \Carbon\Carbon::parse($blog->blog_date)->format('M d, Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </article>
                                </a>
                            @endforeach {{-- End Loop 2 --}}

                        </div> {{-- End Grid --}}

                        @if($user->blogs->count() > 6)
                            <div class="text-center mt-6">
                                <button @click="showAll = !showAll"
                                    class="px-6 py-2 bg-[#0dcaf0] text-white text-sm font-bold rounded-full hover:bg-gray-900 transition-colors">
                                    <span x-text="showAll ? 'Show Fewer' : 'View All ' + {{ $user->blogs->count() }} + ' Blogs'"></span>
                                </button>
                            </div>
                        @endif

                    </div> {{-- End Alpine scope --}}
                </div>
            @endforeach {{-- End Loop 1 --}}

        </div>
    </section>
</div>
@endsection

@php
    $ldJson = [
        "@context" => "https://schema.org",
        "@type" => "CollectionPage",
        "headline" => $page_title,
        "description" => $page_desc,
        "url" => url()->current(), // FIX: Removed {{ }} here
        "publisher" => [
            "@type" => "Organization",
            "name" => "Finance Advisory",
            "logo" => [
                "@type" => "ImageObject",
                "url" => asset('assets/images/others/finance-advisory-logo.png') 
            ]
        ]
    ];
@endphp

@push('scripts')
{{-- AlpineJS (Load only once in main layout if possible, but fine here) --}}
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script type="application/ld+json">
{!! json_encode($ldJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
