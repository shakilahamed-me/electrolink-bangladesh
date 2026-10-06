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


<header class="header-area header-one transparent-header">
    <div class="container">
        <!--====  Header Navigation  ===-->
        <div class="header-navigation">
            <!--====  Header Nav Inner  ===-->
            <div class="nav-inner-menu">
                <!--====  Primary Menu  ===-->
                <div class="primary-menu">
                    <!--====  Site Branding  ===-->
                    <div class="site-branding">
                        <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset($siteInfo->logo) }}" width="85" height="85"
                                alt="{{ $siteInfo->name ?? 'Unique Prime Engineering Solutions Logo' }}" loading="lazy">
                            {{-- {{ $siteInfo->name }} --}}
                        </a>
                    </div>
                    <!--=== Theme Main Menu ===-->
                    <div class="theme-nav-menu">
                        <!-- Theme Menu Top -->
                        <div class="theme-menu-top d-flex justify-content-between d-block d-xl-none mb-4">
                            <div class="site-branding text-center">
                                <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset($siteInfo->logo) }}" width="85" height="85"
                                        alt="{{ $siteInfo->name ?? 'Unique Prime Engineering Solutions Logo' }}" loading="lazy"></a>
                            </div>
                        </div>
                        <!--=== Main Menu ===-->
                        <nav class="main-menu">
                            <ul>
                                <li class="menu-item"><a href="{{ url('/') }}">Home</a></li>
                                <li class="menu-item"><a href="{{ route('aboutUs') }}">About</a></li>

                                {{-- Products Menu --}}
                                @php
                                    $productModule = App\Models\Category::where('module', 'Product')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['subCategories.childCategories'])->orderBy('sorting', 'asc')->get();
                                @endphp
                                <li class="menu-item has-mega-menu">
                                    <a href="{{ route('products') }}">Products <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($productModule as $main)
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->subCategories->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->subCategories->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->subCategories as $sub)
                                                            <li>
                                                                <a href="{{ url($sub->slug) }}" class="sub-cat-link">{{ $sub->name }}</a>
                                                                @if($sub->childCategories->count() > 0)
                                                                    <ul class="mega-child-list">
                                                                        @foreach ($sub->childCategories as $child)
                                                                            <li><a href="{{ url($child->slug) }}" class="child-cat-link">{{ $child->name }}</a></li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>

                                {{-- Industries Menu --}}
                                @php
                                    $industryModule = App\Models\Category::where('module', 'Industry')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['industries' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active'); }])->orderBy('sorting', 'asc')->get();
                                @endphp
                                <li class="menu-item has-mega-menu">
                                    <a href="{{ route('industries') }}">Industries <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($industryModule as $main)
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->industries->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->industries->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->industries as $industry)
                                                            <li>
                                                                <a href="{{ url($industry->slug) }}" class="sub-cat-link">{{ $industry->title }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>

                                {{-- Solutions Menu --}}
                                @php
                                    $solutionModule = App\Models\Category::where('module', 'Solution')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['solutions' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active'); }])->orderBy('sorting', 'asc')->get();
                                @endphp
                                <li class="menu-item has-mega-menu">
                                    <a href="{{ route('solutions') }}">Solutions <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($solutionModule as $main)
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->solutions->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->solutions->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->solutions as $solution)
                                                            <li>
                                                                <a href="{{ url($solution->slug) }}" class="sub-cat-link">{{ $solution->title }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>

                                {{-- Resources Menu --}}
                                @php
                                    $resourceModule = App\Models\Category::where('module', 'Resource')->where('type', 'Main')->whereNull('deleted_at')->where('status', 'Active')->with(['blogs' => function($q) { $q->whereNull('deleted_at')->where('status', 'Active')->where('type', 'Blog'); }])->orderBy('sorting', 'asc')->get();
                                @endphp
                                <li class="menu-item has-mega-menu">
                                    <a href="{{ route('resources') }}">Resources <i class="far fa-angle-down ms-1" style="font-size:12px;"></i></a>
                                    @if($resourceModule->count() > 0)
                                    <div class="mega-menu">
                                        <div class="row w-100 m-0">
                                            @foreach ($resourceModule as $main)
                                                <div class="col-lg-3 col-md-4 mega-menu-item">
                                                    <div class="mega-menu-title-wrap">
                                                        <a href="{{ url($main->slug) }}" class="mega-menu-title">{{ $main->name }}</a>
                                                        @if($main->blogs->count() > 0)
                                                            <div class="mega-menu-toggle"><i class="fas fa-chevron-down"></i></div>
                                                        @endif
                                                    </div>
                                                    @if($main->blogs->count() > 0)
                                                    <ul class="mega-menu-list">
                                                        @foreach ($main->blogs as $blog)
                                                            <li>
                                                                <a href="{{ url($blog->slug) }}" class="sub-cat-link">{{ $blog->title }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </li>

                                <li class="menu-item"><a href="{{ route('gallery') }}">Gallery</a></li>
                                <li class="menu-item"><a href="{{ route('ourBusiness') }}">Our Business</a></li>
                            </ul>
                        </nav> <!--=== Theme Nav Button ===-->

                        <!--=== Theme Menu Bottom ===-->
                        <div class="theme-menu-bottom mt-5 d-block d-xl-none">
                            <h5>Follow Us</h5>
                            <ul class="social-link">
                                <li><a href="{{ $siteInfo->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="{{ $siteInfo->twitter_url }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="{{ $siteInfo->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="{{ $siteInfo->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <!--=== Header Nav Right ===-->
                    <div class="nav-right-item">
                        <div class="nav-action">

                            @if(!empty($siteInfo->portfolio_url))
                                <a href="{{ asset($siteInfo->portfolio_url) }}" target="_blank" class="theme-btn style-one d-none d-md-inline-block ms-3" style="padding: 10px 25px; line-height: 24px; font-size: 14px;">Portfolio</a>
                            @else
                                <a href="{{ route('aboutUs') }}" class="theme-btn style-one d-none d-md-inline-block ms-3" style="padding: 10px 25px; line-height: 24px; font-size: 14px;">Portfolio</a>
                            @endif

                        </div>
                        <div class="navbar-toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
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
