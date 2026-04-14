@extends('frontend.home.layouts.master')

@section('content')

@include('frontend.home.layouts.header')
@include('frontend.home.layouts.menu')

<!-- Breadcrumb -->
<section class="breadcrumb-section" style="background-color: #f9f9f9; padding: 20px 0; margin-top: 20px;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background: transparent; margin-bottom: 0;">
                <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" style="color: #0066b2;">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: #666;">Shop Products</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Page Header -->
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

<!-- Products Section -->
<section style="padding: 60px 0;">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-md-3 col-sm-4">
                <div style="background: #f9f9f9; padding: 25px; border-radius: 5px; border: 1px solid #ddd; margin-bottom: 30px;">
                    <h4 style="color: #333; margin-bottom: 20px; border-bottom: 2px solid #0066b2; padding-bottom: 10px;">
                        <i class="fa fa-filter"></i> Filters
                    </h4>

                    <!-- Categories -->
                    <div style="margin-bottom: 25px;">
                        <h5 style="color: #333; font-size: 0.95rem; margin-bottom: 15px; font-weight: 600;">Categories</h5>
                        @forelse($categories as $category)
                            <label style="display: block; margin-bottom: 10px; cursor: pointer;">
                                <input type="checkbox" class="category-filter" value="{{ $category->id }}" style="margin-right: 8px;">
                                <span style="color: #666; font-size: 0.9rem;">{{ $category->name }}</span>
                            </label>
                        @empty
                            <p style="color: #999; font-size: 0.9rem;">No categories</p>
                        @endforelse
                    </div>

                    <hr style="border-color: #ddd; margin: 20px 0;">

                    <!-- Price Range -->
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

                    <!-- Clear Filters -->
                    <button onclick="clearFilters()" style="width: 100%; padding: 10px; background: #0066b2; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                        <i class="fa fa-redo"></i> Clear Filters
                    </button>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-md-9 col-sm-8">
                <!-- Sort Section -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 15px; background: #f9f9f9; border-radius: 5px;">
                    <span style="color: #666; font-size: 0.95rem;">
                        <strong>{{ $products->count() }}</strong> products found
                    </span>
                    <div>
                        <label style="margin-right: 15px; color: #666;">Sort by:</label>
                        <select id="sortSelect" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; background: white;">
                            <option value="newest">Newest</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                            <option value="popular">Most Popular</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->count() > 0)
                    <div class="row" id="productsGrid">
                        @foreach($products as $product)
                            <div class="col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 30px;">
                                <div style="
                                    background: white;
                                    border: 1px solid #ddd;
                                    border-radius: 5px;
                                    overflow: hidden;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                                    height: 100%;
                                    display: flex;
                                    flex-direction: column;
                                " class="product-card" onmouseover="this.style.boxShadow='0 8px 15px rgba(0,0,0,0.2)'" onmouseout="this.style.boxShadow='0 2px 5px rgba(0,0,0,0.05)'">
                                    
                                    <!-- Product Image -->
                                    <div style="
                                        position: relative;
                                        width: 100%;
                                        height: 220px;
                                        background: #f5f5f5;
                                        overflow: hidden;
                                    ">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;">
                                                <i class="fa fa-image" style="font-size: 3rem;"></i>
                                            </div>
                                        @endif
                                        
                                        @if($product->discount_percentage > 0)
                                            <span style="
                                                position: absolute;
                                                top: 10px;
                                                right: 10px;
                                                background: #e74c3c;
                                                color: white;
                                                padding: 6px 12px;
                                                border-radius: 4px;
                                                font-weight: bold;
                                                font-size: 0.85rem;
                                            ">
                                                -{{ $product->discount_percentage }}%
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Product Info -->
                                    <div style="padding: 18px; flex: 1; display: flex; flex-direction: column;">
                                        <!-- Category -->
                                        @if($product->category)
                                            <span style="color: #0066b2; font-size: 0.85rem; margin-bottom: 8px;">{{ $product->category->name }}</span>
                                        @endif

                                        <!-- Product Name -->
                                        <h5 style="
                                            color: #333;
                                            margin: 0 0 10px 0;
                                            font-size: 1rem;
                                            line-height: 1.4;
                                            min-height: 2.8em;
                                            overflow: hidden;
                                            text-overflow: ellipsis;
                                            display: -webkit-box;
                                            -webkit-line-clamp: 2;
                                            -webkit-box-orient: vertical;
                                        ">
                                            {{ $product->name }}
                                        </h5>

                                        <!-- Rating -->
                                        <div style="margin-bottom: 12px;">
                                            <span style="color: #f39c12;">★★★★★</span>
                                            <span style="color: #999; font-size: 0.85rem;"> (0 reviews)</span>
                                        </div>

                                        <!-- Price Section -->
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

@section('extra-script')
<script>
    function clearFilters() {
        document.querySelectorAll('.category-filter, .price-filter').forEach(input => {
            input.checked = false;
        });
    }

    document.getElementById('sortSelect')?.addEventListener('change', function(e) {
        console.log('Sort by:', e.target.value);
        // TODO: Implement sorting
    });
</script>
@endsection
