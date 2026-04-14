<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display medicines listing page
     */
    public function products(Request $request)
    {
        // Get all categories for filter sidebar
        $categories = Category::all();

        // Build query
        $query = Medicine::query();

        // Category filter
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }

        // Price range filter
        if ($request->has('price') && !empty($request->price)) {
            $priceRange = $request->price;
            if (strpos($priceRange, '-') !== false) {
                [$minPrice, $maxPrice] = explode('-', $priceRange);
                $query->whereBetween('price', [(float)$minPrice, (float)$maxPrice]);
            }
        }

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%");
        }

        // Sort
        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'price-low':
                $query->orderBy('price', 'ASC');
                break;
            case 'price-high':
                $query->orderBy('price', 'DESC');
                break;
            case 'popular':
                $query->orderBy('sales_count', 'DESC');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'DESC');
                break;
        }

        // Get medicines
        $products = $query->get();

        return view('frontend.ecommerce.products', [
            'products' => $products,
            'medicines' => $products,
            'categories' => $categories,
        ]);
    }
}
