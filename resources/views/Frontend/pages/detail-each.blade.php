@extends('Frontend.frontend-layout.app')

@php

    $ldJson = [
        "@context" => "https://schema.org",
        "@type" => "BlogPosting",
        "headline" => $metaTitle ?? 'Finance Advisory',
        "description" => $metaDescription ?? 'Finance Advisory Blog Description',
        "image" => $metaImage ?? asset('assets/images/others/Finance Advisory Logo Design.png'),
        "url" => url()->current(),
        "author" => [
            "@type" => "Person",
            "name" => $blog->user->name ?? 'Finance Advisory Admin'
        ],
        "publisher" => [
            "@type" => "Organization",
            "name" => "Finance Advisory",
            "logo" => [
                "@type" => "ImageObject",
                "url" => asset('assets/images/others/Finance Advisory Logo Design.png')
            ]
        ],
        "datePublished" => $blog->created_at->toIso8601String(),
        "dateModified" => $blog->updated_at->toIso8601String()
    ];
    // 1. Logic for dynamic Meta Title
    $metaTitle = $blog->seo_title ?: $blog->title;

    // 2. Logic for dynamic Meta Description (Stripping tags for meta cleanliness)
    $metaDescription = strip_tags($blog->seo_description ?: ($blog->short_description ?: Str::limit($blog->content, 160)));

    // 3. Logic for dynamic Meta Keywords
    if ($blog->seo_keywords) {
        $metaKeywords = $blog->seo_keywords;
    } else {
        $tags = json_decode($blog->tags, true);
        $metaKeywords = is_array($tags) ? implode(', ', $tags) : 'finance, advisory, blog';
    }

    // 4. Logic for Meta Image
    $metaImage = $blog->image_path ? asset('assets/blog/image/' . $blog->image_path) : asset('assets/images/others/Finance Advisory Logo Design.png');
@endphp

{{-- SEO Injections --}}
@section('meta_title', $metaTitle . ' | Finance Advisory')
@section('meta_description', $metaDescription)
@section('meta_keywords', $metaKeywords)
@section('meta_image', $metaImage)

@section('content')
    <div class="py-12">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 mt-16">

            <section>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

                    <!-- LEFT SIDE: Content -->
                    <div class="col-span-12 lg:col-span-8">
                        @if($blog->file_path || $blog->audio_path)
                            <div class="mb-8 space-y-4">
                                @if($blog->file_path)
                                    <div class="overflow-hidden rounded-md shadow-xl bg-slate-900">
                                        <video controls class="w-full h-auto">
                                            <source src="{{ asset('assets/blog/video/' . $blog->file_path) }}" type="video/mp4">
                                        </video>
                                    </div>
                                @endif

                                @if($blog->audio_path)
                                    <div class="bg-slate-900 text-white p-4 rounded-md shadow-lg border-l-4 border-[#0dcaf0]">
                                        <audio controls class="w-full">
                                            <source src="{{ asset('assets/blog/audio/' . $blog->audio_path) }}" type="audio/mpeg">
                                        </audio>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="bg-white border border-slate-100 rounded-md shadow-sm overflow-hidden">
                            <div class="bg-slate-900 px-8 py-10">
                                <span
                                    class="text-[#0dcaf0] font-black text-xs uppercase tracking-[0.3em] mb-3 block">Featured
                                    Article</span>
                                <h1 class="text-3xl md:text-5xl font-black text-white leading-tight">
                                    {{ $blog->title ?? 'Untitled' }}
                                </h1>
                            </div>

                            <div class="px-3 lg:px-8 py-10 space-y-10">
                                @if($blog->short_description)
                                    <div class="bg-slate-50 border-l-4 border-[#0dcaf0] p-8 rounded-r-2xl">
                                        <div class="flex items-center gap-2 mb-4">
                                            <i class="fas fa-info-circle text-[#0dcaf0] text-sm"></i>
                                            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Executive
                                                Summary</h3>
                                        </div>
                                        <div class="text-slate-700 text-lg leading-relaxed italic">
                                            {!! Illuminate\Support\Str::markdown($blog->short_description) !!}
                                        </div>
                                    </div>
                                @endif

                                <div
                                    class="prose prose-slate max-w-none text-slate-800 text-base md:text-lg leading-relaxed">
                                    {!! \Illuminate\Support\Str::markdown($blog->content) !!}
                                </div>

                                @if($blog->seo_description)
                                    <div class="bg-slate-900 rounded-2xl p-6 border-l-4 border-[#0dcaf0] shadow-xl">
                                        <div class="flex items-center gap-2 mb-3">
                                            <i class="fab fa-google text-[#0dcaf0] text-xs"></i>
                                            <span class="text-xs font-black text-slate-100 uppercase tracking-widest">Search
                                                Snippet Preview</span>
                                        </div>
                                        <div class="text-slate-100 text-base italic leading-relaxed">
                                            {!! \Illuminate\Support\Str::markdown($blog->seo_description) !!}
                                        </div>
                                    </div>
                                @endif

                                @if($blog->tags && json_decode($blog->tags))
                                    <div class="pt-8 border-t border-slate-100">
                                        <span
                                            class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Article
                                            Tags</span>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach(json_decode($blog->tags) as $tag)
                                                <span
                                                    class="bg-white text-slate-600 text-sm font-bold px-4 py-2 rounded-lg border border-slate-200 shadow-sm hover:border-[#0dcaf0] hover:text-[#0dcaf0] transition-all cursor-default">
                                                    #{{ trim($tag) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT SIDE: Ultra-Professional Sidebar -->
                    <div class="col-span-12 lg:col-span-4 space-y-8">

                        <!-- 1. AUTHOR CARD: "The Authority" Design -->
                        <div
                            class="bg-white border border-slate-100 rounded-xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] relative overflow-hidden group">
                            <!-- Subtle background pattern -->
                            <div
                                class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[#0dcaf0]/10 to-transparent rounded-full -mr-16 -mt-16 transition-transform duration-1000 group-hover:scale-150">
                            </div>

                            <div class="relative z-10">
                                <div class="flex items-center gap-5 mb-6">
                                    <div class="relative">
                                        <img src="{{ $blog->user && $blog->user->profile_photo && file_exists(public_path('userimages/' . $blog->user->profile_photo))
                                        ? asset('userimages/' . $blog->user->profile_photo)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($blog->user->name ?? 'Author') . '&background=0dcaf0&color=fff&size=200&bold=true' }}"
                                            alt="{{ $blog->user->name ?? 'Author' }}"
                                            class="w-20 h-20 rounded-full object-cover shadow-2xl ring-1 ring-slate-100">
                                        <div
                                            class="absolute -bottom-0 -right-2 w-7 h-7 bg-[#0dcaf0] rounded-full border-4 border-white flex items-center justify-center">
                                            <i class="fas fa-check text-white text-[8px]"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span
                                            class="block text-[10px] font-black text-[#0dcaf0] uppercase tracking-[0.2em] mb-1">Verified
                                            Author</span>
                                        <h3 class="text-xl font-black text-slate-900 tracking-tight">
                                            {{ $blog->user->name ?? 'Anonymous' }}
                                        </h3>
                                        <p class="text-xs text-slate-400 font-medium">Content Contributor</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 pt-6 border-t border-slate-50">
                                    <div class="text-center p-3 rounded-2xl bg-slate-50/50">
                                        <span
                                            class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Released</span>
                                        <span
                                            class="text-sm font-bold text-slate-700">{{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}</span>
                                    </div>
                                    <div class="text-center p-3 rounded-2xl bg-slate-50/50">
                                        <span
                                            class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Status</span>
                                        <span class="text-sm font-bold text-[#0dcaf0]">Published</span>
                                    </div>
                                </div>

                                @if($blog->user->email ?? false)
                                    <a href="mailto:{{ $blog->user->email }}"
                                        class="mt-4 flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-slate-900 text-white text-xs font-bold uppercase tracking-widest hover:bg-[#0dcaf0] transition-all shadow-lg shadow-slate-200">
                                        <i class="fas fa-envelope"></i>
                                        Contact Author
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- 2. ANALYTICS: "The Pulse" Widget -->
                        <div class="bg-white border border-slate-100 rounded-xl p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                            <div class="flex items-center justify-between mb-8">
                                <div>
                                    <h3 class="text-slate-900 font-black text-lg tracking-tighter uppercase">Article Pulse
                                    </h3>
                                    <div class="h-1 w-8 bg-[#0dcaf0] mt-1 rounded-full"></div>
                                </div>
                                <i class="fas fa-chart-bar text-slate-200 text-2xl"></i>
                            </div>

                            <div class="space-y-5">
                                <!-- Views -->
                                <div class="group cursor-default">
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Total
                                            Reach</span>
                                        <span
                                            class="text-lg font-black text-slate-900">{{ number_format($blog->views ?? 0) }}</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-50 rounded-full overflow-hidden">
                                        <div class="h-full bg-slate-900 w-full rounded-full transition-all duration-1000">
                                        </div>
                                    </div>
                                </div>
                                <!-- Likes -->
                                <div class="group cursor-default">
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Community
                                            Love</span>
                                        <span
                                            class="text-lg font-black text-[#0dcaf0]">{{ number_format($blog->likes ?? 0) }}</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-50 rounded-full overflow-hidden">
                                        <div class="h-full bg-[#0dcaf0] w-3/4 rounded-full transition-all duration-1000">
                                        </div>
                                    </div>
                                </div>
                                <!-- Shares -->
                                <div class="group cursor-default">
                                    <div class="flex justify-between items-end mb-2">
                                        <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Social
                                            Impact</span>
                                        <span
                                            class="text-lg font-black text-slate-900">{{ number_format($blog->shares ?? 0) }}</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-50 rounded-full overflow-hidden">
                                        <div class="h-full bg-slate-400 w-1/2 rounded-full transition-all duration-1000">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. CLASSIFICATION: "The Path" Design -->
                        <div class="bg-slate-900 rounded-xl p-8 shadow-xl relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 opacity-10">
                                <i class="fas fa-folder-open text-8xl text-white"></i>
                            </div>

                            <h3
                                class="text-white font-black text-lg uppercase tracking-widest mb-8 flex items-center gap-3">
                                <span class="text-[#0dcaf0]">01</span>
                                Taxonomy
                            </h3>

                            <div class="relative space-y-0">
                                <!-- Vertical Line Connector -->
                                <div
                                    class="absolute left-4 top-2 bottom-2 w-[1px] bg-gradient-to-b from-[#0dcaf0] via-slate-700 to-transparent">
                                </div>

                                <!-- Category -->
                                <div class="relative pl-10 pb-10">
                                    <div
                                        class="absolute left-[11px] top-1 w-2.5 h-2.5 rounded-full bg-[#0dcaf0] shadow-[0_0_15px_#0dcaf0]">
                                    </div>
                                    <span
                                        class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-1">Primary
                                        Domain</span>
                                    <p class="text-white text-base font-bold tracking-tight">
                                        {{ $blog->category->name ?? 'Uncategorized' }}
                                    </p>
                                </div>

                                <!-- SubCategory -->
                                <div class="relative pl-10">
                                    <div
                                        class="absolute left-[12px] top-1 w-2 h-2 rounded-full border-2 border-slate-600 bg-slate-900">
                                    </div>
                                    <span
                                        class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] mb-1">Sub
                                        Division</span>
                                    <p class="text-[#0dcaf0] text-base font-bold tracking-tight">
                                        {{ $blog->SubCategory->name ?? 'General' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- 4. MEDIA LINKS: Modern Action Buttons -->
                        @if($blog->video_url || $blog->audio_url)
                            <div class="space-y-4 pt-4">
                                <div class="flex items-center gap-4 mb-2">
                                    <div class="h-[1px] flex-1 bg-slate-100"></div>
                                    <span class="text-[12px] font-black text-slate-500 uppercase tracking-[0.4em]">Media
                                        Resources</span>
                                    <div class="h-[1px] flex-1 bg-slate-100"></div>
                                </div>

                                @if($blog->video_url)
                                    <a href="{{ $blog->video_url }}" target="_blank"
                                        class="group flex items-center justify-between p-2 pr-6 bg-white border border-slate-100 rounded-2xl hover:border-slate-900 transition-all duration-300">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white transition-transform group-hover:scale-95">
                                                <i class="fas fa-play text-xs"></i>
                                            </div>
                                            <div>
                                                <span
                                                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Video
                                                    Content</span>
                                                <p class="text-sm font-bold text-slate-900">Watch Now</p>
                                            </div>
                                        </div>
                                        <i
                                            class="fas fa-external-link-alt text-slate-200 group-hover:text-slate-900 transition-colors text-xs"></i>
                                    </a>
                                @endif

                                @if($blog->audio_url)
                                    <a href="{{ $blog->audio_url }}" target="_blank"
                                        class="group flex items-center justify-between p-2 pr-6 bg-white border border-slate-100 rounded-2xl hover:border-slate-900 transition-all duration-300">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-12 h-12 rounded-full bg-[#0dcaf0] flex items-center justify-center text-white transition-transform group-hover:scale-95">
                                                <i class="fas fa-microphone-alt text-xs"></i>
                                            </div>
                                            <div>
                                                <span
                                                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Audio
                                                    Content</span>
                                                <p class="text-sm font-bold text-slate-900">Listen Now</p>
                                            </div>
                                        </div>
                                        <i
                                            class="fas fa-external-link-alt text-slate-200 group-hover:text-slate-900 transition-colors text-xs"></i>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection

@push('scripts')
    <script type="application/ld+json">
                {!! json_encode($ldJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!}
                </script>
@endpush