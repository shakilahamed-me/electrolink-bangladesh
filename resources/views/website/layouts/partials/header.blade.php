@php
    $parentCategories = App\Models\Category::whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Main')
        ->orderBy('sorting', 'asc')
        ->get();

    $focusAreas = App\Models\Service::whereNull('deleted_at')
        ->where('status', 'Active')
        ->orderBy('sorting', 'asc')
        ->get();

    $activitesList = App\Models\Blog::whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Blog')
        ->orderBy('created_at', 'desc')
        ->get();

    $projectList = App\Models\Blog::whereNull('deleted_at')
        ->where('status', 'Active')
        ->where('type', 'Projects')
        ->orderBy('created_at', 'desc')
        ->get();

@endphp


@if(!empty($siteInfo?->phone) || !empty($siteInfo?->email) || !empty($siteInfo?->address))
<div class="el-top-bar" id="elTopBar">
    <div class="container-fluid iconic-container">
        <div class="el-top-bar-inner">
            <div class="el-top-bar-left">
                @if(!empty($siteInfo?->phone))
                    <a href="tel:{{ $siteInfo->phone }}" class="el-top-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>{{ $siteInfo->phone }}</span>
                    </a>
                @endif
                @if(!empty($siteInfo?->email))
                    <a href="mailto:{{ $siteInfo->email }}" class="el-top-item">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $siteInfo->email }}</span>
                    </a>
                @endif
            </div>
            @if(!empty($siteInfo?->address))
                <div class="el-top-bar-right d-none d-md-flex">
                    <span class="el-top-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $siteInfo->address }}</span>
                    </span>
                </div>
            @endif
        </div>
    </div>
</div>
<script>
    (function () {
        var topBar = document.getElementById('elTopBar');
        if (!topBar) return;
        var toggleTopBar = function () {
            if (window.scrollY > 30) {
                topBar.classList.add('el-top-bar--hidden');
            } else {
                topBar.classList.remove('el-top-bar--hidden');
            }
        };
        window.addEventListener('scroll', toggleTopBar, { passive: true });
        toggleTopBar();
    })();
</script>
@endif

<header class="header-area header-one iconic-header-nav">
    <div class="container-fluid iconic-container">
        <!--====  Header Navigation  ===-->
        <div class="header-navigation">
            <!--====  Header Nav Inner  ===-->
            <div class="nav-inner-menu">
                <!--====  Primary Menu  ===-->
                <div class="primary-menu">
                    <!--====  Site Branding  ===-->
                    <div class="site-branding">
                        <a href="{{ route('home') }}" class="brand-logo">
                            @if(!empty($siteInfo?->logo))
                                <img src="{{ asset($siteInfo->logo) }}" alt="{{ $siteInfo->name ?? config('app.name') }}">
                            @else
                                <span style="font-weight: 700; font-size: 18px; color: #111827;">{{ config('app.name') }}</span>
                            @endif
                        </a>
                    </div>
                    <!--=== Theme Main Menu ===-->
                    <div class="theme-nav-menu">
                        <!-- Theme Menu Top -->
                        <div class="theme-menu-top d-flex justify-content-between d-block d-xl-none mb-4">
                            <div class="site-branding text-center">
                                <a href="{{ route('home') }}" class="brand-logo">
                                    @if(!empty($siteInfo?->logo))
                                        <img src="{{ asset($siteInfo->logo) }}" alt="{{ $siteInfo->name ?? config('app.name') }}" loading="lazy">
                                    @else
                                        <span style="font-weight: 700; font-size: 18px; color: #111827;">{{ config('app.name') }}</span>
                                    @endif
                                </a>
                            </div>
                        </div>
                        <!--=== Main Menu ===-->
                        @php
                            $currentModule = $module ?? ($categoryInfo->module ?? null);
                            $isHomeActive = request()->routeIs('home');
                            $isAboutActive = request()->routeIs('aboutUs');
                            $isProductsActive = request()->routeIs('products', 'products.catalog', 'brands', 'brand.details')
                                || isset($productInfo)
                                || $currentModule === 'Product';
                            $isIndustriesActive = request()->routeIs('industries', 'industry.details')
                                || $currentModule === 'Industry';
                            $isSolutionsActive = request()->routeIs('solutions', 'solution.details')
                                || $currentModule === 'Solution';
                            $isBlogActive = request()->routeIs('resources', 'resource.details', 'activities', 'activitesDetails', 'news', 'news.details', 'events', 'events.details')
                                || (isset($blogInfo) && (($blogInfo->type ?? '') === 'Blog'))
                                || $currentModule === 'Resource';
                            $isGalleryActive = request()->routeIs('gallery');
                            $isContactActive = request()->routeIs('contactUs');
                        @endphp
                        <nav class="main-menu">
                            <ul>
                                <li class="menu-item {{ $isHomeActive ? 'active' : '' }}">
                                    <a href="{{ url('/') }}">
                                        <span class="nav-link-text">Home<span class="iconic-hover-line"></span></span>
                                    </a>
                                </li>
                                <li class="menu-item {{ $isAboutActive ? 'active' : '' }}">
                                    <a href="{{ route('aboutUs') }}">
                                        <span class="nav-link-text">About<span class="iconic-hover-line"></span></span>
                                    </a>
                                </li>

                                {{-- Products Menu --}}
                                @php
                                    $activeProdRefs = App\Models\Product::where('status', 'Active')->get(['category_id', 'sub_category_id']);
                                    $activeProdCatIds = $activeProdRefs->pluck('category_id')->filter()->unique();
                                    $activeProdSubIds = $activeProdRefs->pluck('sub_category_id')->filter()->unique();

                                    $productModule = App\Models\Category::where('module', 'Product')
                                        ->where('type', 'Main')
                                        ->whereNull('deleted_at')
                                        ->where('status', 'Active')
                                        ->with(['subCategories' => function($q) use ($activeProdSubIds) {
                                            $q->whereNull('deleted_at')
                                              ->where('status', 'Active')
                                              ->whereIn('id', $activeProdSubIds->isNotEmpty() ? $activeProdSubIds : [-1])
                                              ->orderBy('sorting', 'asc');
                                        }, 'subCategories.childCategories'])
                                        ->orderBy('sorting', 'asc')
                                        ->get()
                                        ->filter(function($main) use ($activeProdCatIds) {
                                            return $activeProdCatIds->contains($main->id) || $main->subCategories->count() > 0;
                                        })
                                        ->values();
                                @endphp
                                <li class="menu-item has-mega-menu {{ $isProductsActive ? 'active' : '' }}">
                                    <a href="{{ route('products') }}">
                                        <span class="nav-link-text">Products<span class="iconic-hover-line"></span></span>
                                        @if($productModule->count() > 0)
                                            <i class="far fa-angle-down ms-1" style="font-size:11px;"></i>
                                        @endif
                                    </a>
                                    @if($productModule->count() > 0)
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($productModule as $main)
                                                <div class="col-lg-3 col-md-6 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <span class="mega-menu-pill"></span>
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->subCategories->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->subCategories->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->subCategories->take(12) as $sub)
                                                            <li>
                                                                <a href="{{ url($sub->slug) }}" class="sub-cat-link">
                                                                    <span>{{ $sub->name }}</span>
                                                                </a>
                                                                @if($sub->childCategories->count() > 0)
                                                                    <ul class="mega-child-list">
                                                                        @foreach ($sub->childCategories->take(6) as $child)
                                                                            <li><a href="{{ url($child->slug) }}" class="child-cat-link">{{ $child->name }}</a></li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                        @if($main->subCategories->count() > 12)
                                                            <li>
                                                                <a href="{{ url($main->slug) }}" class="mega-menu-more">View all ({{ $main->subCategories->count() }}) &rarr;</a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </li>

                                {{-- Industries Menu --}}
                                @php
                                    $industryModule = App\Models\Category::where('module', 'Industry')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['industries' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active'); }])->orderBy('sorting', 'asc')->get();
                                @endphp
                                <li class="menu-item has-mega-menu {{ $isIndustriesActive ? 'active' : '' }}">
                                    <a href="{{ route('industries') }}">
                                        <span class="nav-link-text">Industries<span class="iconic-hover-line"></span></span>
                                        @if($industryModule->count() > 0)
                                            <i class="far fa-angle-down ms-1" style="font-size:11px;"></i>
                                        @endif
                                    </a>
                                    @if($industryModule->count() > 0)
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($industryModule as $main)
                                                <div class="col-lg-3 col-md-6 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <span class="mega-menu-pill"></span>
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->industries->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->industries->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->industries->take(12) as $industry)
                                                            <li>
                                                                <a href="{{ url($industry->slug) }}" class="sub-cat-link">
                                                                    <span>{{ $industry->title }}</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                        @if($main->industries->count() > 12)
                                                            <li>
                                                                <a href="{{ url($main->slug) }}" class="mega-menu-more">View all ({{ $main->industries->count() }}) &rarr;</a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </li>

                                {{-- Solutions Menu --}}
                                @php
                                    $solutionModule = App\Models\Category::where('module', 'Solution')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['solutions' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active'); }])->orderBy('sorting', 'asc')->get();
                                @endphp
                                <li class="menu-item has-mega-menu {{ $isSolutionsActive ? 'active' : '' }}">
                                    <a href="{{ route('solutions') }}">
                                        <span class="nav-link-text">Solutions<span class="iconic-hover-line"></span></span>
                                        @if($solutionModule->count() > 0)
                                            <i class="far fa-angle-down ms-1" style="font-size:11px;"></i>
                                        @endif
                                    </a>
                                    @if($solutionModule->count() > 0)
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($solutionModule as $main)
                                                <div class="col-lg-3 col-md-6 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <span class="mega-menu-pill"></span>
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->solutions->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->solutions->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->solutions->take(12) as $solution)
                                                            <li>
                                                                <a href="{{ url($solution->slug) }}" class="sub-cat-link">
                                                                    <span>{{ $solution->title }}</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                        @if($main->solutions->count() > 12)
                                                            <li>
                                                                <a href="{{ url($main->slug) }}" class="mega-menu-more">View all ({{ $main->solutions->count() }}) &rarr;</a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </li>

                                {{-- Blog Menu --}}
                                <li class="menu-item {{ $isBlogActive ? 'active' : '' }}">
                                    <a href="{{ route('resources') }}">
                                        <span class="nav-link-text">Blog<span class="iconic-hover-line"></span></span>
                                    </a>
                                </li>

                                <li class="menu-item {{ $isGalleryActive ? 'active' : '' }}">
                                    <a href="{{ route('gallery') }}">
                                        <span class="nav-link-text">Gallery<span class="iconic-hover-line"></span></span>
                                    </a>
                                </li>

                                <li class="menu-item {{ $isContactActive ? 'active' : '' }}">
                                    <a href="{{ route('contactUs') }}">
                                        <span class="nav-link-text">Contact<span class="iconic-hover-line"></span></span>
                                    </a>
                                </li>
                            </ul>
                        </nav> <!--=== Theme Nav Button ===-->

                        <!--=== Theme Menu Bottom ===-->
                        <div class="theme-menu-bottom mt-5 d-block d-xl-none">
                            <h5>Follow Us</h5>
                            <ul class="social-link">
                                @if(!empty($siteInfo?->facebook_url))<li><a href="{{ $siteInfo->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>@endif
                                @if(!empty($siteInfo?->twitter_url))<li><a href="{{ $siteInfo->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a></li>@endif
                                @if(!empty($siteInfo?->linkedin_url))<li><a href="{{ $siteInfo->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>@endif
                                @if(!empty($siteInfo?->youtube_url))<li><a href="{{ $siteInfo->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a></li>@endif
                            </ul>
                        </div>
                    </div>
                    <!--=== Header Nav Right ===-->
                    <div class="nav-right-item">
                        <div class="nav-action">
                            @php
                                $portUrl = !empty($siteInfo->portfolio_url) ? $siteInfo->portfolio_url : route('aboutUs');
                            @endphp
                            <a href="{{ $portUrl }}" target="_blank" class="iconic-portfolio-btn d-none d-md-inline-flex">
                                <span>Portfolio</span>
                                <i class="far fa-file-pdf ms-1"></i>
                            </a>
                        </div>
                        <button type="button" class="navbar-toggler" aria-label="Toggle navigation">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>



@push('js')
<script>
    $(document).ready(function() {
        // Mega Menu Toggle Subcategories Logic (Event Delegation)
        $(document).on('click', '.mega-menu-title-wrap', function(e) {
            // Prevent if it's already being handled by children links
            if ($(e.target).closest('a').hasClass('mega-menu-title')) return;
            
            var $wrap = $(this);
            var $item = $wrap.closest('.mega-menu-item');
            
            $item.toggleClass('active');
            $item.find('.mega-menu-list').stop().slideToggle(300);
            $wrap.find('.mega-menu-toggle').toggleClass('active');
            
            e.stopPropagation();
        });

        // Dedicated click handler for the toggle box itself
        $(document).on('click', '.mega-menu-toggle', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).closest('.mega-menu-title-wrap').trigger('click');
        });

        // Ensure title links are still clickable for navigation
        $(document).on('click', '.mega-menu-title', function(e) {
            e.stopPropagation();
        });
    });
</script>
@endpush
