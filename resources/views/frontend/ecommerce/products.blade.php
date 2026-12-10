@extends('frontend.home.layouts.master')
 
@section('content')
 
@include('frontend.home.layouts.header')
@include('frontend.home.layouts.menu')
 
<section class="breadcrumb-section" style="background-color: #f9f9f9; padding: 20px 0; margin-top: 20px;">
<div class="container">
<nav aria-label="breadcrumb">
<ol class="breadcrumb" style="background: transparent; margin-bottom: 0;">
<li class="breadcrumb-item">
<a href="{{ route('frontend.home') }}" style="color: #0066b2;">Home</a>
</li>
<li class="breadcrumb-item active" aria-current="page" style="color: #666;">Shop Products</li>
</ol>
</nav>
</div>
</section>
 
<section style="padding: 40px 0; background: linear-gradient(135deg, #e8f4f8 0%, #f0f8ff 100%); color: #333; text-align: center;">
<div class="container">
<h1 style="font-size: 2.5rem; margin: 0; font-weight: 700; color: #333;">
<i class="fa fa-pills"></i> Pharmacy Products
</h1>
<p style="margin: 15px 0 0 0; font-size: 1.1rem; color: #666;">
            Quality pharmaceutical and health products for your wellness
</p>
</div>
</section>
 
<section style="padding: 60px 0;">
<div class="container">
<div class="row">
<div class="col-md-3 col-sm-4">
<div style="background: #f9f9f9; padding: 25px; border-radius: 5px; border: 1px solid #ddd; margin-bottom: 30px;">
<h4 style="color: #333; margin-bottom: 20px; border-bottom: 2px solid #0066b2; padding-bottom: 10px;">
<i class="fa fa-filter"></i> Filters
</h4>
 
                    <div style="margin-bottom: 25px;">
<h5 style="color: #333; font-size: 0.95rem; margin-bottom: 15px; font-weight: 600;">Categories</h5>
 
                        @forelse($categories as $category)
<form action="{{ route('frontend.shop') }}" method="GET" style="margin: 0;">
                                @foreach(['sort', 'price', 'search'] as $filter)
                                    @if(request()->filled($filter))
<input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
                                    @endif
                                @endforeach
 
                                <label style="display: block; margin-bottom: 10px; cursor: pointer;">
<input type="checkbox"
                                           name="category"
                                           value="{{ $category->id }}"
                                           class="category-filter"
                                           style="margin-right: 8px;"
                                           @checked((string) request('category', '') === (string) $category->id)
                                           onchange="this.form.requestSubmit()">
<span style="color: #666; font-size: 0.9rem;">{{ $category->name }}</span>
</label>
 
                                <noscript>
<button type="submit">Apply category</button>
</noscript>
</form>
                        @empty
<p style="color: #999; font-size: 0.9rem;">No categories</p>
                        @endforelse
</div>
 
                    <hr style="border-color: #ddd; margin: 20px 0;">
 
                    <div style="margin-bottom: 25px;">
<h5 style="color: #333; font-size: 0.95rem; margin-bottom: 15px; font-weight: 600;">Price Range</h5>
<label style="display: block; margin-bottom: 10px; cursor: pointer;">
<input type="checkbox" class="price-filter" value="0-1000" style="margin-right: 8px;">
<span style="color: #666; font-size: 0.9rem;">Under ₱1,000</span>
</label>
<label style="display: block; margin-bottom: 10px; cursor: pointer;">
<input type="checkbox" class="price-filter" value="1000-5000" style="margin-right: 8px;">
<span style="color: #666; font-size: 0.9rem;">₱1,000 - ₱5,000</span>
</label>
<label style="display: block; margin-bottom: 10px; cursor: pointer;">
<input type="checkbox" class="price-filter" value="5000-10000" style="margin-right: 8px;">
<span style="color: #666; font-size: 0.9rem;">₱5,000 - ₱10,000</span>
</label>
<label style="display: block; margin-bottom: 10px; cursor: pointer;">
<input type="checkbox" class="price-filter" value="10000" style="margin-right: 8px;">
<span style="color: #666; font-size: 0.9rem;">Above ₱10,000</span>
</label>
</div>
 
                    <hr style="border-color: #ddd; margin: 20px 0;">
 
                    <a href="{{ route('frontend.shop', ['sort' => request('sort', 'alphabetical'), 'search' => request('search')]) }}"
                       style="display: block; width: 100%; padding: 10px; background: #0066b2; color: white; border-radius: 4px; text-align: center; text-decoration: none; font-weight: 600;">
<i class="fa fa-redo"></i> Clear Filters
</a>
</div>
</div>
 
            <div class="col-md-9 col-sm-8">
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 30px; padding: 15px; background: #f9f9f9; border-radius: 5px;">
<span style="color: #666; font-size: 0.95rem;">
<strong>{{ $products->count() }}</strong> products found
</span>
 
                    <form action="{{ route('frontend.shop') }}" method="GET" style="margin: 0;">
                        @foreach(['category', 'price', 'search'] as $filter)
                            @if(request()->filled($filter))
<input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
                            @endif
                        @endforeach
 
                        <label for="sortSelect" style="margin-right: 15px; color: #666;">Sort by:</label>
<select id="sortSelect" name="sort" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; background: white;">
<option value="alphabetical" @selected(request('sort', 'alphabetical') === 'alphabetical')>Alphabetical: A–Z</option>
<option value="newest" @selected(request('sort') === 'newest')>Newest</option>
<option value="price-low" @selected(request('sort') === 'price-low')>Price: Low to High</option>
<option value="price-high" @selected(request('sort') === 'price-high')>Price: High to Low</option>
<option value="popular" @selected(request('sort') === 'popular')>Most Popular</option>
</select>
<button type="submit" style="padding: 8px 12px; background: #0066b2; color: white; border: 1px solid #0066b2; border-radius: 4px; cursor: pointer;">
                            Apply
</button>
</form>
</div>
 
                @if($products->count() > 0)
<div class="row" id="productsGrid">
                        @foreach($products as $product)
<div class="col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 30px;">
<div class="product-card"
                                     style="background: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.05); height: 100%; display: flex; flex-direction: column;"
                                     onmouseover="this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)'"
                                     onmouseout="this.style.boxShadow='0 2px 5px rgba(0,0,0,0.05)'">
<div style="position: relative; width: 100%; height: 220px; background: #f5f5f5; overflow: hidden;">
                                        @if($product->image)
<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;">
<i class="fa fa-image" style="font-size: 3rem;"></i>
</div>
                                        @endif
 
                                        @if($product->discount_percentage > 0)
<span style="position: absolute; top: 10px; right: 10px; background: #e74c3c; color: white; padding: 6px 12px; border-radius: 4px; font-weight: bold; font-size: 0.85rem;">
                                                -{{ $product->discount_percentage }}%
</span>
                                        @endif
</div>
 
                                    <div style="padding: 18px; flex: 1; display: flex; flex-direction: column;">
                                        @if($product->category)
<span style="color: #0066b2; font-size: 0.85rem; margin-bottom: 8px;">{{ $product->category->name }}</span>
                                        @endif
 
                                        <h5 style="color: #333; margin: 0 0 10px 0; font-size: 1rem; line-height: 1.4; min-height: 2.8em; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                            {{ $product->name }}
</h5>
 
                                        <div style="margin-bottom: 12px;">
<span style="color: #f39c12;">★★★★★</span>
<span style="color: #999; font-size: 0.85rem;"> (0 reviews)</span>
</div>
 
                                        <div style="margin-top: auto; padding-top: 12px; border-top: 1px solid #eee;">
                                            @if($product->original_price > $product->price)
<span style="color: #999; text-decoration: line-through; margin-right: 8px;">₱{{ number_format($product->original_price, 2) }}</span>
                                            @endif
<div style="color: #0066b2; font-size: 1.3rem; font-weight: 700;">
                                                ₱{{ number_format($product->price, 2) }}
</div>
</div>
</div>
</div>
</div>
                        @endforeach
</div>
                @else
<div style="text-align: center; padding: 60px 20px;">
<i class="fa fa-inbox" style="font-size: 3rem; color: #ccc; margin-bottom: 20px; display: block;"></i>
<h4 style="color: #666;">No Products Found</h4>
<p style="color: #999;">Try adjusting your filters or check back soon!</p>
</div>
                @endif
</div>
</div>
</div>
</section>
@endsection
 
@section('extra-head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection