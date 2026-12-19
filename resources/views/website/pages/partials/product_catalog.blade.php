@php
    $selectedCategoryIds = $selectedCategoryIds ?? [];
    $selectedBrandIds = $selectedBrandIds ?? [];
    $activeCategories = $filterCategories->whereIn('id', $selectedCategoryIds);
    $activeBrands = $filterBrands->whereIn('id', $selectedBrandIds);
    $hasActiveFilters = $activeCategories->isNotEmpty() || $activeBrands->isNotEmpty();

    $waRaw = !empty($siteInfo->whatsapp_number) ? $siteInfo->whatsapp_number : ($siteInfo->phone ?? '');
    $waDigits = preg_replace('/\D+/', '', $waRaw);
    if (str_starts_with($waDigits, '0') && strlen($waDigits) === 11) {
        $waDigits = '88' . $waDigits;
    }
@endphp

<main class="pl-page-wrap">

    <!--====== Start Catalog Grid Section ======-->
    <section class="pl-main-sec">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left Filter Sidebar -->
                <div class="col-lg-3 col-md-12">
                    <aside class="pl-filter-card">
                        <div class="pl-filter-head">
                            <div class="pl-filter-title">
                                <span class="pl-dot"></span>
                                <span>FILTER EQUIPMENT</span>
                            </div>
                            <a href="{{ route('products.catalog') }}" class="pl-reset-link">Reset All</a>
                        </div>

                        <form id="plFilterForm" action="{{ route('products.catalog') }}" method="GET">
                            @if($filterCategories->count() > 0)
                            <div class="pl-filter-group">
                                <div class="pl-group-head">
                                    <span>CATEGORY</span>
                                    <span>({{ $filterCategories->count() }})</span>
                                </div>
                                <div class="pl-filter-list">
                                    @foreach($filterCategories as $cat)
                                        @php
                                            $isChecked = in_array($cat->id, $selectedCategoryIds);
                                        @endphp
                                        <label class="pl-filter-item {{ $isChecked ? 'is-active' : '' }}">
                                            <input type="checkbox"
                                                   name="categories[]"
                                                   value="{{ $cat->id }}"
                                                   class="pl-filter-check"
                                                   {{ $isChecked ? 'checked' : '' }}>
                                            <span class="pl-checkbox-ui">
                                                <i class="fas fa-check"></i>
                                            </span>
                                            <span class="pl-item-label">{{ $cat->name }}</span>
                                            <span class="pl-item-count">({{ $cat->product_count }})</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            @if($filterBrands->count() > 0)
                            <div class="pl-filter-group">
                                <div class="pl-group-head">
                                    <span>BRAND</span>
                                    <span>({{ $filterBrands->count() }})</span>
                                </div>
                                <div class="pl-filter-list">
                                    @foreach($filterBrands as $brandItem)
                                        @php
                                            $isChecked = in_array($brandItem->id, $selectedBrandIds);
                                        @endphp
                                        <label class="pl-filter-item {{ $isChecked ? 'is-active' : '' }}">
                                            <input type="checkbox"
                                                   name="brands[]"
                                                   value="{{ $brandItem->id }}"
                                                   class="pl-filter-check"
                                                   {{ $isChecked ? 'checked' : '' }}>
                                            <span class="pl-checkbox-ui">
                                                <i class="fas fa-check"></i>
                                            </span>
                                            <span class="pl-item-label">{{ $brandItem->name }}</span>
                                            <span class="pl-item-count">{{ $brandItem->product_count }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </form>
                    </aside>
                </div>

                <!-- Right Main Product Area -->
                <div class="col-lg-9 col-md-12">
                    <div class="pl-toolbar">
                        <div class="pl-toolbar-left">
                            <a href="{{ route('products') }}" class="pl-back-pill">
                                <i class="fas fa-arrow-left"></i>
                                <span>Back to Overview</span>
                            </a>

                            @if($hasActiveFilters)
                                <span class="pl-active-label">Active:</span>
                                @foreach($activeCategories as $activeCat)
                                    @php
                                        $remainingCats = array_values(array_diff($selectedCategoryIds, [$activeCat->id]));
                                        $removeUrl = route('products.catalog', array_filter([
                                            'categories' => $remainingCats,
                                            'brands' => $selectedBrandIds,
                                        ]));
                                    @endphp
                                    <a href="{{ $removeUrl }}" class="pl-active-pill" title="Remove {{ $activeCat->name }}">
                                        <span>{{ $activeCat->name }}</span>
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endforeach
                                @foreach($activeBrands as $activeBrand)
                                    @php
                                        $remainingBrands = array_values(array_diff($selectedBrandIds, [$activeBrand->id]));
                                        $removeUrl = route('products.catalog', array_filter([
                                            'categories' => $selectedCategoryIds,
                                            'brands' => $remainingBrands,
                                        ]));
                                    @endphp
                                    <a href="{{ $removeUrl }}" class="pl-active-pill" title="Remove {{ $activeBrand->name }}">
                                        <span>{{ $activeBrand->name }}</span>
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endforeach
                            @elseif(!empty($activeSubLabel))
                                <span class="pl-active-label">Active:</span>
                                <a href="{{ route('products.catalog') }}" class="pl-active-pill">
                                    <span>{{ $activeSubLabel }}</span>
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>

                        @if($hasActiveFilters || !empty($activeSubLabel))
                            <a href="{{ route('products.catalog') }}" class="pl-clear-link">Clear all</a>
                        @endif
                    </div>

                    @if($items->count() > 0)
                        <div class="row g-3">
                            @foreach($items as $product)
                                @php
                                    $waText = urlencode("Hi, I'm interested in {$product->name}. Can you provide the price and details?");
                                @endphp
                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 d-flex align-items-stretch">
                                    <div class="pl-card w-100">
                                        <a href="{{ url($product->slug) }}" class="pl-card-img">
                                            <img src="{{ productImage($product->thumbnail) }}" alt="{{ $product->name }}" loading="lazy">
                                        </a>
                                        <div class="pl-card-body">
                                            <h3 class="pl-card-title">
                                                <a href="{{ url($product->slug) }}" title="{{ $product->name }}">{{ $product->name }}</a>
                                            </h3>
                                            @if(!empty($waDigits))
                                                <a href="https://wa.me/{{ $waDigits }}?text={{ $waText }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="pl-card-wa-btn">
                                                    <i class="fab fa-whatsapp"></i>
                                                    <span>Get Special Price</span>
                                                </a>
                                            @else
                                                <a href="{{ route('contactUs') }}" class="pl-card-wa-btn">
                                                    <i class="fas fa-envelope"></i>
                                                    <span>Get Special Price</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($items instanceof \Illuminate\Pagination\AbstractPaginator && $items->hasPages())
                            <div class="pl-pagination-wrap mt-4">
                                {{ $items->links() }}
                            </div>
                        @endif
                    @else
                        <div class="pl-empty-state">
                            <div class="pl-empty-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h3>No Products Found</h3>
                            <p>We couldn't find any products matching your selected filters.</p>
                            <a href="{{ route('products.catalog') }}" class="pl-empty-btn">View All Products</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!--====== End Catalog Grid Section ======-->
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('plFilterForm');
        if (!form) return;
        form.querySelectorAll('.pl-filter-check').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                form.submit();
            });
        });
    });
</script>
