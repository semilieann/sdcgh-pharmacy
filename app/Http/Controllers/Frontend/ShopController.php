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
 
        // Filters accept one value or several (category[]=1&category[]=2)
        $selectedCategories = array_filter((array) $request->query('category', []), 'is_numeric');
        $selectedPrices = array_filter((array) $request->query('price', []), function ($range) {
            return is_string($range) && preg_match('/^\d+(-\d+)?$/', $range);
        });

        if ($selectedCategories) {
            $query->whereIn('category_id', $selectedCategories);
        }

        if ($selectedPrices) {
            $query->where(function ($priceQuery) use ($selectedPrices) {
                foreach ($selectedPrices as $range) {
                    [$minPrice, $maxPrice] = array_pad(explode('-', $range), 2, null);

                    $priceQuery->orWhere(function ($rangeQuery) use ($minPrice, $maxPrice) {
                        $rangeQuery->where('price', '>=', (float) $minPrice);

                        if ($maxPrice !== null) {
                            $rangeQuery->where('price', '<', (float) $maxPrice);
                        }
                    });
                }
            });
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
            'selectedCategories' => $selectedCategories,
            'selectedPrices' => $selectedPrices,
        ]);
    }
}