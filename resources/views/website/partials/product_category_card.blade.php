<div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 load-more-item" @if(($index ?? 0) >= 12) style="display: none;" @endif>
    <a href="{{ url($category->slug) }}" class="pc-card {{ $cardClass ?? '' }}">
        <div class="pc-thumb">
            @if(!empty($category->image))
                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
            @else
                <div class="d-flex align-items-center justify-content-center w-100 h-100 bg-light text-muted" style="min-height: 180px;">
                    <i class="fas fa-image fa-2x opacity-50"></i>
                </div>
            @endif
        </div>
        <div class="pc-body">
            <div>
                <h3 class="pc-title {{ !empty($category->short_text) ? 'bl-title' : '' }}">{{ $category->name }}</h3>
                @if(!empty($category->short_text))
                    <p class="bl-excerpt">{{ $category->short_text }}</p>
                @endif
            </div>
            <div class="pc-footer">
                <span class="pc-link-label">{{ $actionLabel ?? 'View Products' }}</span>
                <span class="pc-arrow"><i class="fas fa-arrow-right"></i></span>
            </div>
        </div>
    </a>
</div>
