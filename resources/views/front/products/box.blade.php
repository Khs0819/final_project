   <div class="product-card">
       <img src="{{ $product->image_url }}" alt="{{ $product->trans_name }}">
       <div class="product-info">
           <div class="product-title">
               <h3>{{ $product->trans_name }}</h3>
           </div>

           <div class="price">
               @if ($product->sale_price)
                   <span class="current-price">{{ $product->sale_price }}$</span>
                   <del class="old-price">{{ $product->price }} $</del>
               @else
                   <span class="current-price">{{ $product->price }}$</span>
               @endif
           </div>

           <div class="review">
               <i class="bx bxs-star"></i> ({{ $product->reviews->count() }} Reviews)
           </div>

           <div class="card-actions">
               @if (!auth()->check() || auth()->user()->role !== 'admin')
                   <button class="add-to-cart"
                       onclick="addToCart({{ $product->id }}, '{{ addslashes($product->trans_name) }}', '{{ $product->image_url }}', {{ $product->sale_price ?? $product->price }})">
                       {{ __('website.add_to_cart') }}
                   </button>
                   <button class="fav-btn" id="fav-{{ $product->id }}"
                       onclick="toggleFavorite({{ $product->id }}, '{{ addslashes($product->trans_name) }}', '{{ $product->image_url }}', {{ $product->sale_price ?? $product->price }})">
                       <i class="fa-regular fa-heart"></i>
                   </button>
               @endif
               <a class="view-details"
                   href="{{ route('front.product', $product->id) }}">{{ __('website.view_details') }}</a>
           </div>
       </div>
   </div>
