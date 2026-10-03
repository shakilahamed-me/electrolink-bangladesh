   <div class="top-businesses-area-01">
       <div class="inner-01">
           <div class="title">
               <h2 class="hdg2-01">Products</h2>
           </div>
           <div class="js-top-more-01">
               <ul class="panel-01">
                   @foreach ($categoryList as $sub)
                       <li>
                           <a href="{{ route('dynamicUrl', ['slug' => $sub->slug]) }}">
                               <div class="img">
                                   <img src="{{ asset($sub->image) }}" alt="{{ $sub->name }}" width="60"
                                       height="60" loading="lazy"
                                       onerror="this.onerror=null;this.src='{{ asset('frontend/images/no-image.png') }}';"
                                       style="object-fit: cover; border-radius: 4px;">
                               </div>
                               <b>{{ $sub->name }}</b>
                           </a>
                       </li>
                   @endforeach
               </ul>


           </div>
           <!-- / .inner-01 -->
       </div>
       <!-- / .top-businesses-area-01 -->
   </div>
