<header class="bg-[#fff] shadow-lg fixed top-0 w-full z-50">
    <div class="max-w-[1700px] mx-auto flex justify-between items-center md:p-4 p-5 relative">
        <!-- Logo -->
        <a href="/">
            <img src="{{ asset('assets/images/others/finance-advisory-logo.png') }}" class="h-[40px] w-auto" alt="Logo">
        </a>

        <!-- Mobile Menu Button -->
        <button id="menu-btn" class="lg:hidden text-[#111111] focus:outline-none">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>

        <!-- Desktop Menu -->
        <nav class="hidden lg:flex">
            <ul class="flex items-center space-x-5 text-[#111111]">

                @php
                    // Recursive function to render categories with subcategories
                    function renderCategory($category)
                    {
                        $hasSub = $category->subcategories && $category->subcategories->count();
                        $arrow = $hasSub
                            ? '<i class="fas fa-chevron-down ml-1 text-sm transition-transform duration-300 group-hover:rotate-180"></i>'
                            : '';

                        // Main category (not clickable)
                        echo '<li class="relative group">';
                        echo '<span class="transition duration-300 font-medium flex items-center cursor-default">' . $category->name . $arrow . '</span>';

                        // Subcategories (clickable)
                        if ($hasSub) {
                            echo '<ul class="absolute left-0 bg-white shadow-lg rounded hidden group-hover:block min-w-[280px]">';
                            foreach ($category->subcategories as $sub) {
                                $subLink = $sub->slug ? route("frontend.subcategory", $sub->slug) : "javascript:void(0)";
                                echo '<li>';
                                echo '<a href="' . $subLink . '" class="block px-4 py-2 hover:bg-[#0dcaf0] hover:text-white">' . $sub->name . '</a>';
                                echo '</li>';
                            }
                            echo '</ul>';
                        }

                        echo '</li>';
                    }
                @endphp


                {{-- Main 5 Categories --}}
                @if(isset($mainCategories) && $mainCategories->count())
                    @foreach($mainCategories as $category)
                        {!! renderCategory($category) !!}
                    @endforeach
                @endif
                {{-- "More" Dropdown for remaining categories --}}
                @if(isset($moreCategories) && $moreCategories->count())
                    <li class="relative group/more">
                        {{-- More button --}}
                        <a href="javascript:void(0)"
                            class="transition duration-300 hover:text-[#0dcaf0] font-medium flex items-center">
                            More
                            <i
                                class="fas fa-chevron-down ml-1 text-sm transition-transform duration-300 group-hover/more:rotate-180"></i>
                        </a>

                        {{-- Level 1: Categories list --}}
                        <ul
                            class="absolute left-0 mt-0 bg-white shadow-xl rounded min-w-[280px] hidden group-hover/more:block z-50 border border-gray-100 overflow-hidden">
                            @foreach($moreCategories as $category)
                                <li class="group/category border-b border-gray-50 last:border-0">
                                    {{-- Category link --}}
                                    <a href="{{ $category->slug ? route('frontend.subcategory', $category->slug) : 'javascript:void(0)' }}"
                                        class="block px-4 py-3 hover:bg-gray-50 hover:text-[#0dcaf0] flex justify-between items-center transition-colors font-medium text-gray-700">
                                        {{ $category->name }}

                                        @if($category->subcategories && $category->subcategories->count())
                                            {{-- Icon rotates when parent category is hovered --}}
                                            <i
                                                class="fas fa-chevron-down text-[10px] transition-transform duration-300 group-hover/category:rotate-180"></i>
                                        @endif
                                    </a>

                                    {{-- Level 2: Subcategories (Appears BELOW the category) --}}
                                    @if($category->subcategories && $category->subcategories->count())
                                        <ul class="bg-gray-50 hidden group-hover/category:block">
                                            @foreach($category->subcategories as $sub)
                                                <li>
                                                    <a href="{{ $sub->slug ? route('frontend.subcategory', $sub->slug) : 'javascript:void(0)' }}"
                                                        class="block pl-8 pr-4 py-2 text-sm text-gray-600 hover:bg-[#0dcaf0] hover:text-white transition-colors">
                                                        {{ $sub->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif


                <li>
                    <a href="/login"
                        class="inline-flex items-center px-4 py-1 border border-gray-400 rounded-lg text-black hover:text-[#0dcaf0] hover:border-[#0dcaf0] transition-all duration-200 font-serif">
                        <i class="fas fa-plus mr-2 text-sm"></i>
                        <span class="text-md">Create an Event</span>
                    </a>
                </li>
                <li>
                    <a href="/register" class="ml-4 px-2 py-2 rounded-full hover:text-[#0dcaf0]">
                        <i class="fas fa-user-plus mr-2 text-[#0dcaf0]"></i> Register
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="overflow-hidden  transition-all duration-500 lg:hidden bg-[#fff] w-full px-4">
        <ul class="flex flex-col gap-4 text-[#111111] mt-4 pb-4">
            @foreach($headerCategories as $category)
                <li class="flex flex-col">
                    <a href="{{ $category->slug ? route('frontend.subcategory', $category->slug) : 'javascript:void(0)' }}"
                        class="font-medium flex justify-between items-center px-2 py-2 hover:text-[#0dcaf0]">
                        {{ $category->name }}
                        @if($category->subcategories && $category->subcategories->count())
                            <i class="fas fa-chevron-down ml-2 text-sm"></i>
                        @endif
                    </a>
                    @if($category->subcategories && $category->subcategories->count())
                        <ul class="pl-4 mt-1 hidden flex-col">
                            @foreach($category->subcategories as $sub)
                                <li>
                                    <a href="{{ $sub->slug ? route('frontend.subcategory', $sub->slug) : 'javascript:void(0)' }}"
                                        class="block px-2 py-1 hover:text-[#0dcaf0]">
                                        {{ $sub->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
            <li>
                <a href="/login"
                    class="inline-flex items-center px-4 py-1 border border-gray-400 rounded-lg text-black hover:text-[#0dcaf0] hover:border-[#0dcaf0] transition-all duration-200 font-serif">
                    <i class="fas fa-plus mr-2 text-sm"></i>
                    <span class="text-md">Create an Event</span>
                </a>
            </li>
            <li>
                <a href="/register" class="ml-4 px-2 py-2 rounded-full hover:text-[#0dcaf0]">
                    <i class="fas fa-user-plus mr-2 text-[#0dcaf0]"></i> Register
                </a>
            </li>
        </ul>
    </div>
</header>
<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');

    /* Toggle mobile menu */
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    /* Accordion submenu toggle */
    document.querySelectorAll('#mobile-menu > ul > li > a').forEach(link => {
        link.addEventListener('click', function (e) {
            const submenu = this.nextElementSibling;
            const icon = this.querySelector('i');

            if (submenu && submenu.tagName === 'UL') {
                e.preventDefault();

                // Close all other submenus
                document.querySelectorAll('#mobile-menu ul ul').forEach(sub => {
                    if (sub !== submenu) {
                        sub.classList.add('hidden');
                        const otherIcon = sub.parentElement.querySelector('i');
                        if (otherIcon) otherIcon.classList.remove('rotate-180');
                    }
                });

                // Toggle current submenu
                submenu.classList.toggle('hidden');

                // Rotate arrow
                if (icon) icon.classList.toggle('rotate-180');
            }
        });
    });
</script>