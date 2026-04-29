@extends('Frontend.frontend-layout.app')

@php
    $page_title = $subcategory->seo_title ?? $subcategory->name;
    $page_desc = $subcategory->seo_description ?? '';
    $share_img = $subcategory->image_path
        ? asset('assets/subcategory/image/' . $subcategory->image_path)
        : asset('assets/images/others/finance-advisory-logo.png');
@endphp

@section('meta_title', $page_title)
@section('meta_description', $page_desc)
@section('meta_image', $share_img)

@section('content')
    <div class="bg-[#f8fafc] min-h-screen py-12 px-4 sm:px-6 lg:px-8 mt-[60px]">

        {{-- SECTION 0: CATEGORY INFO (8x4 Layout) --}}
        
        <section class="max-w-[1800px] mx-auto mb-5 lg:mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:gap-5 xl:gap-5">

               <div class="lg:col-span-8">
                    <div class="relative group overflow-hidden rounded-md shadow-xl bg-white">
                        <div class="h-[400px] mf:h-[600px] lg:h-[600px] xl:h-[600px] overflow-hidden">
                            @if($category->image_path)
                                <img src="{{ asset('assets/category/image/' . $category->image_path) }}"
                                    alt="{{ $category->name }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="flex items-center justify-center h-full bg-slate-200">
                                    <i class="fas fa-image text-slate-600 fa-5x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent">
                        </div>
                        <div class="absolute bottom-10 left-10">
                            <!-- Professional size: text-xs (12px) for labels -->
                            <span
                                class="bg-[#0dcaf0] text-white text-xs font-black uppercase tracking-[0.3em] px-4 py-1.5 rounded-full mb-4 inline-block">Primary
                                Category</span>
                            <!-- Professional size: text-4xl to 6xl for hero titles -->
                            <h1 class="text-4xl md:text-6xl font-black text-white leading-tight drop-shadow-lg">{{ $category->name }}
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="bg-white border border-slate-100 rounded-md p-8 shadow-sm h-full relative overflow-hidden group">
                        <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#0dcaf0]/5 rounded-full blur-3xl group-hover:bg-[#0dcaf0]/10 transition-colors"></div>
                        <div class="relative z-10 mb-3">
                            <!-- Professional size: text-xl for secondary headers -->
                            <h3 class="text-slate-900 font-bold text-xl flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#0dcaf0] text-white text-sm">
                                    <i class="fas fa-shapes"></i>
                                </span>
                                Category : {{ $category->name }}
                            </h3>
                        </div>
                        <div class="space-y-4 relative z-10">
                            <div>
                                <!-- Professional size: text-xs for field labels -->
                                <span class="block text-xs font-black text-[#0dcaf0] uppercase tracking-widest mb-2">Search Headline</span>
                                <!-- Professional size: text-lg for important meta titles -->
                                <p class="text-slate-800 text-lg font-bold leading-snug">
                                    {{ $category->seo_title }}
                                </p>
                            </div>
                            <div>
                                <span class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Target Keywords</span>
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                    <!-- Professional size: text-sm for technical data -->
                                    <p class="text-slate-600 text-sm leading-relaxed font-mono">
                                        {{ str_replace(',', ' • ', $category->seo_keywords ?? $category->seo_keyword) }}
                                    </p>
                                </div>
                            </div>
                            <div>
                                <span class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Discovery Tags</span>
                                <div class="flex flex-wrap gap-2">
                                    @if($category->tags)
                                        @php 
                                            $catTags = is_array(json_decode($category->tags)) ? json_decode($category->tags) : explode(',', $category->tags); 
                                        @endphp
                                        @foreach($catTags as $tag)
                                            <!-- Professional size: text-sm for tags -->
                                            <span class="bg-white text-slate-600 text-sm font-bold px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm hover:border-[#0dcaf0] hover:text-[#0dcaf0] transition-all cursor-default">
                                                #{{ trim($tag) }}
                                            </span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <div class="space-y-3 pt-3 border-t border-slate-50">
                                <div>
                                    <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Internal Overview</span>
                                    <!-- Professional size: text-base for readable body text -->
                                    <p class="text-slate-600 text-base leading-relaxed">
                                        {{ $category->description }}
                                    </p>
                                </div>
                                @if($category->seo_description)
                                    <div class="bg-slate-900 rounded-2xl p-5 border-l-4 border-[#0dcaf0] shadow-xl">
                                        <div class="flex items-center gap-2 mb-3">
                                            <i class="fab fa-google text-[#0dcaf0] text-xs"></i>
                                            <span class="text-xs font-bold text-slate-100 uppercase tracking-tighter">Search Snippet</span>
                                        </div>
                                        <!-- Professional size: text-base (or text-sm for snippets) -->
                                        <p class="text-slate-100 text-base italic leading-relaxed">
                                            "{{ $category->seo_description }}"
                                        </p>
                                    </div>
                                @endif
                            </div>

                        </div>
                    <i class="fas fa-folder-open absolute bottom-6 right-6 text-slate-50 text-6xl pointer-events-none group-hover:text-slate-100 transition-colors"></i>
                </div>
            </div>
        </section>


        {{-- SECTION 1: SUBCATEGORY INFO (8x4 Layout) --}}

        <section class="max-w-[1800px] mx-auto mb-5 lg:mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-2 lg:gap-5">
            <div class="lg:col-span-8">
                <div class="bg-slate-900 rounded-md overflow-hidden shadow-xl border border-slate-800">
                    <div class="grid grid-cols-1 md:grid-cols-2 items-stretch">
                        <div class="relative h-[400px] mf:h-[600px] lg:h-[600px] xl:h-[600px] ">
                            @if($subcategory->image_path)
                                <img src="{{ asset('assets/subcategory/image/' . $subcategory->image_path) }}"
                                    alt="{{ $subcategory->name }}"
                                    class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 hover:scale-105"
                                    style="image-rendering: -webkit-optimize-contrast;">
                            @else
                                <div class="flex items-center justify-center h-full bg-slate-800">
                                    <i class="fas fa-layer-group text-slate-600 fa-4x"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 shadow-[inset_0_0_100px_rgba(0,0,0,0.2)] pointer-events-none">
                            </div>
                        </div>
                        <div class="p-8 md:p-12 flex flex-col justify-center bg-slate-900 h-full">
                            <!-- Professional size: text-xs (Label) -->
                            <span class="text-[#0dcaf0] font-black text-xs uppercase tracking-[0.3em] mb-4 block">
                                Subcategory Insights
                            </span>
                            <!-- Professional size: text-4xl to 5xl (Main Heading) -->
                            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6 leading-tight">
                                {{ $subcategory->name }}
                            </h2>
                            <div class="h-1 w-16 bg-[#0dcaf0] mb-8 rounded-full"></div>
                            <div class="mb-8">
                                <!-- Professional size: text-xs (Label) -->
                                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Overview
                                </h4>
                                <!-- Professional size: text-base to lg (Readable body) -->
                                <p class="text-slate-300 leading-relaxed text-base md:text-lg">
                                    {{ $subcategory->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-4">
                <div class="bg-white border border-slate-100 rounded-md p-8 shadow-sm h-full relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-[#0dcaf0]/5 rounded-full blur-3xl group-hover:bg-[#0dcaf0]/10 transition-colors"></div>
                    <div class="relative z-10 mb-8">
                        <!-- Professional size: text-xl (Sidebar Title) -->
                        <h3 class="text-slate-900 font-bold text-xl flex items-center gap-3">
                            <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-[#0dcaf0] text-white text-xs">
                                <i class="fas fa-chart-line"></i>
                            </span>
                            Optimization Details
                        </h3>
                    </div>
                    <div class="space-y-8 relative z-10">
                        <div class="group/item">
                            <!-- Professional size: text-xs (Label) -->
                            <span class="block text-xs font-black text-[#0dcaf0] uppercase tracking-widest mb-2">Search Headline</span>
                            <!-- Professional size: text-lg (SEO Headline) -->
                            <p class="text-slate-800 text-lg font-bold leading-snug group-hover/item:text-slate-600 transition-colors">
                                {{ $subcategory->seo_title }}
                            </p>
                        </div>
                        <div>
                            <!-- Professional size: text-xs (Label) -->
                            <span class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Target Keywords</span>
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <!-- Professional size: text-sm (Technical data) -->
                                <p class="text-slate-600 text-sm leading-relaxed font-mono">
                                    {{ str_replace(',', ' • ', $subcategory->seo_keywords) }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <!-- Professional size: text-xs (Label) -->
                            <span class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Topic Categorization</span>
                            <div class="flex flex-wrap gap-2">
                                @if($subcategory->tags)
                                    @php 
                                        $tags = is_array(json_decode($subcategory->tags)) ? json_decode($subcategory->tags) : explode(',', $subcategory->tags); 
                                    @endphp
                                    @foreach($tags as $tag)
                                        <!-- Professional size: text-sm (Tag labels) -->
                                        <span class="bg-white text-slate-600 text-sm font-bold px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm hover:border-[#0dcaf0] hover:text-[#0dcaf0] transition-all cursor-default">
                                            #{{ trim($tag) }}
                                        </span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        @if($subcategory->seo_description)
                            <div class="pt-8 mt-4 border-t border-slate-100">
                                <div class="bg-slate-900 rounded-2xl p-5 border-l-4 border-[#0dcaf0]">
                                    <div class="flex items-center gap-2 mb-3">
                                        <i class="fab fa-google text-slate-400 text-xs"></i>
                                        <!-- Professional size: text-xs (Label) -->
                                        <span class="text-xs font-bold text-slate-100 uppercase tracking-tighter">Search Snippet Preview</span>
                                    </div>
                                    <!-- Professional size: text-base (Snippet body) -->
                                    <p class="text-slate-100 text-base italic leading-relaxed">
                                        "{{ $subcategory->seo_description }}"
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <i class="fas fa-fingerprint absolute bottom-6 right-6 text-slate-100 text-6xl pointer-events-none"></i>
                </div>
            </div>
        </div>
        </section>

        {{-- SECTION 2: BLOGS GRID --}}

        <section class="max-w-[1700px] mx-auto py-7 md:py-10 lg:py-16">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 px-4 gap-4">
                <div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 leading-none">
                        LATEST ARTICLES <br>
                        <span class="text-[#0dcaf0] text-xl font-medium tracking-tight">Curated in
                            "{{ $subcategory->name }}"</span>
                    </h2>
                </div>
                <div class="h-px flex-grow bg-slate-200 mx-8 hidden lg:block"></div>
                <div class="text-right">
                    <span
                        class="text-slate-600 text-sm font-bold uppercase tracking-widest">{{ $subcategory->blogs->count() }}
                        Posts Available</span>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-5 lg:px-4">
                @foreach($subcategory->blogs as $blog)
                    <a href="{{ route('frontend.show', $blog->slug) }}" class="group">
                        <article
                            class="bg-white rounded-md overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500 h-full flex flex-col">
                            <div class="relative h-64 overflow-hidden">
                                @if($blog->image_path)
                                    <img src="{{ asset('assets/blog/image/' . $blog->image_path) }}" alt="{{ $blog->title }}"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                        <i class="fas fa-paragraph text-slate-300 fa-3x"></i>
                                    </div>
                                @endif
                                <div
                                    class="absolute top-5 left-5 bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl shadow-sm text-center">
                                    <span
                                        class="block text-sm font-black text-slate-900 leading-none">{{ \Carbon\Carbon::parse($blog->blog_date)->format('d') }}</span>
                                    <span
                                        class="block text-[10px] font-bold text-[#0dcaf0] uppercase tracking-tighter">{{ \Carbon\Carbon::parse($blog->blog_date)->format('M') }}</span>
                                </div>
                            </div>
                            <div class="p-8 flex flex-col flex-grow ">
                                <div class="flex items-center gap-2 mb-4">
                                    <span class="w-2 h-2 rounded-full bg-[#0dcaf0]"></span>
                                    <span
                                        class="text-[10px] font-black text-slate-600 uppercase tracking-widest">{{ \Carbon\Carbon::parse($blog->created_at)->diffForHumans() }}</span>
                                </div>

                                <h3
                                    class="text-xl font-bold text-slate-900 group-hover:text-[#0dcaf0] transition-colors line-clamp-2 mb-4 leading-snug">
                                    {{ $blog->title }}
                                </h3>

                                <p class="text-sm text-slate-500 line-clamp-3 mb-8 flex-grow leading-relaxed">
                                    {{ Str::limit(strip_tags($blog->short_description), 120) }}
                                </p>

                                <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ ($blog->user->profile_photo) ? asset('userimages/' . $blog->user->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($blog->user->name) . '&background=0dcaf0&color=fff' }}"
                                            alt="{{ $blog->user->name }}"
                                            class="w-8 h-8 rounded-full border-2 border-slate-100">
                                        <span class="text-xs font-bold text-slate-700">{{ $blog->user->name }}</span>
                                    </div>
                                    <span class="text-[#0dcaf0] group-hover:translate-x-1 transition-transform">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection