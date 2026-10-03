{{-- <div class="common_product_widget">
    @if ($productInfo->hasDiscount)
        <span class="discount">{{ $productInfo->discount }} Off</span>
    @endif
    <div class="image">
        <a href="{{ route('productDetails', ['slug' => $productInfo->slug]) }}" class="d-block w-100">
            <img src="{{ $productInfo->thumbnail }}" alt="2" class="img-fluid w-100 p-4" loading="lazy"
                onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
        </a>
    </div>
    <div class="text text-center">
        <a href="{{ route('productDetails', ['slug' => $productInfo->slug]) }}" class="product_title line_limit_2">
            {{ $productInfo->product_name }}
        </a>
        <div class="rating">
            @php
                $averageRating = $productInfo->rating[0]?->average_rating ?? 0;
                $integerPart = floor($averageRating);
                $decimalPart = $averageRating - $integerPart;
            @endphp

            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $integerPart)
                    <i class="fa-solid fa-star"></i>
                @elseif ($i == ceil($averageRating) && $decimalPart > 0)
                    <i class="fa-solid fa-star-half"></i>
                @else
                    <i class="fa-regular fa-star"></i>
                @endif
            @endfor

        </div>
        @if ($productInfo->sell_rate > 0)
            <span>BDT: <small>{{ $productInfo->sell_rate }}</small></span>
        @else
            <span>Ask for Price</span>
        @endif

        <div class="product_action d-flex justify-content-between align-items-center">
            <button name="white-list-{{ $productInfo->product_id }}" title="Add to Wishlist"
                class="wishlist whitelist-product favorite_btn_{{ $productInfo->product_id }}"
                onclick="addToWhtieList({{ $productInfo->product_id }})"><i class="fa-regular fa-heart"></i></button>


            @if ($productInfo->sell_rate > 0)
                <a href="javascript:void(0)" class="get_quote" onclick="addToCart({{ $productInfo->stock_id }})">Add To
                    Cart</a>
            @else
                <a href="javascript:void(0)" class="get_quote" onclick="addToCart({{ $productInfo->stock_id }})">Get
                    Quote</a>
            @endif

            <button name="cart-btn-{{ $productInfo->product_id }}" class="cart" title="Add to Cart"
                onclick="addToCart({{ $productInfo->stock_id }})">
                <i class="fa-solid fa-cart-shopping"></i>
            </button>
        </div>

        <div class="compare-container py-1 px-2 mt-2">
            <input type="checkbox" id="compare_{{ $productInfo->product_id }}" class="compare-checkbox"
                data-product-id="{{ $productInfo->product_id }}">
            <label for="compare_{{ $productInfo->product_id }}" class="compare-label p-0">
                Compare
            </label>
        </div>
    </div>
</div> --}}
