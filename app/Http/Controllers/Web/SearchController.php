<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim($request->query('q', ''));
        $products = collect();

        if ($query !== '') {
            $products = Product::published()
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('short_description', 'LIKE', "%{$query}%")
                        ->orWhere('description', 'LIKE', "%{$query}%")
                        ->orWhere('material', 'LIKE', "%{$query}%")
                        ->orWhere('sku', 'LIKE', "%{$query}%")
                        ->orWhereHas('category', function ($cq) use ($query) {
                            $cq->where('name', 'LIKE', "%{$query}%");
                        });
                })
                ->with(['images', 'category', 'approvedReviews'])
                ->paginate(12)
                ->withQueryString();
        }

        $suggestedCategories = Category::active()->take(4)->get();
        $popularProducts = Product::bestsellers()->with(['images', 'category'])->take(4)->get();

        return view('web.search', compact('query', 'products', 'suggestedCategories', 'popularProducts'));
    }

    /**
     * Live search suggestions for header search pop-up overlay.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 1) {
            $popular = Product::published()
                ->bestsellers()
                ->with(['images', 'category'])
                ->take(5)
                ->get()
                ->map(fn (Product $product): array => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category?->name ?? 'Collection',
                    'price' => '₹'.number_format((float) $product->price, 2),
                    'image' => $product->primary_image_url,
                    'url' => route('product.show', $product->slug),
                ]);

            return response()->json([
                'label' => 'Popular Pieces',
                'results' => $popular,
            ]);
        }

        $results = Product::published()
            ->where(function ($q) use ($query): void {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('short_description', 'LIKE', "%{$query}%")
                    ->orWhere('material', 'LIKE', "%{$query}%")
                    ->orWhere('sku', 'LIKE', "%{$query}%")
                    ->orWhereHas('category', function ($cq) use ($query): void {
                        $cq->where('name', 'LIKE', "%{$query}%");
                    });
            })
            ->with(['images', 'category'])
            ->take(8)
            ->get()
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name ?? 'Collection',
                'price' => '₹'.number_format((float) $product->price, 2),
                'image' => $product->primary_image_url,
                'url' => route('product.show', $product->slug),
            ]);

        return response()->json([
            'label' => 'Matching Pieces',
            'results' => $results,
            'search_url' => route('search', ['q' => $query]),
        ]);
    }
}
