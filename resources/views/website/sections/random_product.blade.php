  <h2 class="hdg2-01">Featured Products</h2>
  <ul class="top-businesses-index-01">
      @foreach ($randomProducts as $product)
          <li>
              <a href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">
                  <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}">
                  <b>{{ $product->name }}</b>
              </a>
              <div class="data-catch_list">
                  <ul class="list-01">
                      <li>{!! Str::limit($product->short_description, 100) !!}</li>
                  </ul>
              </div>
          </li>
      @endforeach

  </ul>
