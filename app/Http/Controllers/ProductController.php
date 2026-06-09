<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{

    public function index(Request $request): Response
    {
        // Get Page
        $cacheId = (!empty($request->input('page')) ? (int)$request->input('page') : 1).'_';
        // Get category filter
        $cacheId .= $request->filled('category') ? $request->category.'_' : '';

        switch ($request->input('sort')) {
            case 'price-low':
                $cacheId .= 'price_asc_';
                break;
            case 'price-high':
                $cacheId .= 'price_desc_';
                break;
            case 'newest':
                $cacheId .= 'created_at_desc_';
                break;
            case 'rating':
                $cacheId .= 'reviews_count_desc_';
                break;
            default:
                $cacheId .= 'id_asc_';
        }

        $products = Cache::remember($cacheId, now()->addHours(2), function () use ($request, $cacheId) {
            $query = Product::join('categories', 'products.category_id', '=', 'categories.id')
                ->leftJoin('reviews', 'products.id', '=', 'reviews.product_id')
                ->select(['products.*', 'categories.name as category_name'])
                ->selectRaw('ifnull(count(reviews.id), 0) as reviews_count, ifnull(round(avg(reviews.rating),1),0) as rating')
                ->groupBy('products.id');

            // Apply category filter
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            // Apply search filter
            if ($request->filled('search')) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%');
            }
            // Apply sorting
            switch ($request->input('sort')) {
                case 'price-low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price-high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'rating':
                    $query->orderBy('reviews_count', 'desc');
                    break;
                default:
                    $query->orderBy('id', 'asc');
            }

            $products = $query->paginate(10);

            foreach ($products->items() as $product) {
                $product->category_color = \App\Enum\CategoryColor::getColor($product->category_name);
            }
            Log::info("CACHE | KEY | $cacheId | CREATED");
            return $products;
        });

        $categories = Cache::remember('categories_save', now()->addHours(2), function () {
            Log::info("CACHE | KEY | categories_save | CREATED");
            return Category::orderBy('name')->get();
        });

        return Inertia::render('Catalogue', [
            'products' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
            'filters' => [
                'search' => $request->get('search'),
                'category' => $request->get('category'),
                'sort' => $request->get('sort', 'featured'),
            ],
            'categories' => $categories,
        ]);
    }

    /**
     * Display a single product.
     */
    public function show(Product $product): Response
    {
        $product->load(['reviews', 'category']);

        return Inertia::render('Product', [
            'product' => $product,
        ]);
    }
}
