<?php

 
namespace App\Http\Controllers\Frontend;
 
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
 
class ShopController extends Controller
{
    public function products(Request $request)
    {
        $request->validate([
            'sort' => 'sometimes|string|in:alphabetical,newest,price-low,price-high,popular',
        ]);
 
        $categories = Category::all();
        $query = Medicine::query();
 
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category_id', $request->category);
        }
 
        if ($request->has('price') && !empty($request->price)) {
            $priceRange = $request->price;
 
            if (strpos($priceRange, '-') !== false) {
                [$minPrice, $maxPrice] = explode('-', $priceRange);
                $query->whereBetween('price', [(float) $minPrice, (float) $maxPrice]);
            }
        }
 
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
 
            $query->where(function ($searchQuery) use ($searchTerm) {
                $searchQuery->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('description', 'LIKE', "%{$searchTerm}%");
            });
        }
 
        $sortBy = $request->query('sort', 'alphabetical');
 
        switch ($sortBy) {
            case 'newest':
                $query->orderByDesc('created_at')->orderByDesc('id');
                break;
 
            case 'price-low':
                $query->orderBy('price')->orderBy('name')->orderBy('id');
                break;
 
            case 'price-high':
                $query->orderByDesc('price')->orderBy('name')->orderBy('id');
                break;
 
            case 'popular':
                $query->orderByDesc('is_popular')->orderBy('name')->orderBy('id');
                break;
 
            default:
                $query->orderBy('name')->orderBy('id');
                break;
        }
 
        $products = $query->get();
 
        return view('frontend.ecommerce.products', [
            'products' => $products,
            'medicines' => $products,
            'categories' => $categories,
        ]);
    }
}