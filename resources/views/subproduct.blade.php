@include('navbar')

@php
use Illuminate\Support\Str;
@endphp


 

<link rel="stylesheet" href="{{ asset('css/main.css') }}">
<link rel="stylesheet" href="{{ asset('css/subproduct.css') }}">


<div class="products-grid">
    @foreach ($subcategory->products as $product)
        <a href="{{ route('product.show', $product->id) }}" class="product-card">
        <img src="{{ asset('storage/'. $product->image) }}" width="200">

            <div class="card-body">
                <h3>{{ $product->name_localized }}</h3>
                <!-- <h3>{{ $product->name }}</h3> -->
                <!-- <h2> {{ Str::words($product->name, 3, '...') }}</h2> -->
                <h5>Size availability:  {{ $product->size }}</h5>
                <p>Description and features:  {{ Str::words($product->description_localized,15, '...') }}</p>
                <button>find more</button>
            </div>
        </a>
    @endforeach
</div>

 @include('footer')
 