<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if (!is_feature_enabled('Ecommerce', true)) {
            return redirect()->route('home')->with('info', 'The E-Commerce store catalog is currently deactivated.');
        }

        try {
            // Get AI customized content
            $customPage = \App\Models\Page::where('slug', 'products')->where('is_active', true)->first();
            $customContent = $customPage ? $customPage->content : null;

            // \Log::info('ProductController@index Request:', $request->all());
            $category = null;
            $query = Product::with('images')->where('stock', '>', 0);

            if ($request->has('deals')) {
                if (!is_feature_enabled('FlashSales')) {
                    return redirect()->route('products.index');
                }
                // User requested to show all products even with deals param
                // $query->whereNotNull('discount_price')->whereRaw('discount_price < price');
            }

            // Filters
            $categories = [];
            if ($request->has('category')) {
                $rawCats = $request->input('category');
                if (!is_array($rawCats)) {
                    $rawCats = [$rawCats];
                }

                // Filter out empty or 'all'
                $rawCats = array_filter($rawCats, function ($c) {
                    return $c != '' && $c != 'all';
                });

                if (!empty($rawCats)) {
                    $query->where(function ($bigQ) use ($rawCats) {
                        foreach ($rawCats as $catVal) {
                            $bigQ->orWhere(function ($subQ) use ($catVal) {
                                if (is_numeric($catVal)) {
                                    $subQ->whereHas('categories', function ($sq) use ($catVal) {
                                        $sq->where('categories.id', $catVal);
                                    });
                                } else {
                                    // Find by name
                                    $catModel = Category::where('name', $catVal)->first();
                                    if ($catModel) {
                                        $subQ->whereHas('categories', function ($sq) use ($catModel) {
                                            $sq->where('categories.id', $catModel->id);
                                        });
                                    } else {
                                        // Fallback legacy column
                                        $subQ->where('category', $catVal);
                                    }
                                }
                            });
                        }
                    });
                    $category = $rawCats; // For view state, pass array
                }
            }

            $brand = $request->get('brand');
            if ($brand) {
                $query->where('brand', $brand);
            }

            if ($request->has('q') && !empty($request->q)) {
                $search = trim($request->q);
                $keywords = array_filter(explode(' ', $search));

                $query->where(function ($q) use ($search, $keywords) {
                    // 1. Full phrase match (Highest priority implicitly by data, but here just OR condition)
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('slug', 'like', "%$search%")
                        ->orWhere('brand', 'like', "%$search%")
                        ->orWhere('sku', 'like', "%$search%")
                        ->orWhere('short_description', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%")
                        ->orWhere('custom_attributes', 'like', "%$search%");

                    // 2. If multiple words, try to match ALL keywords (intersection)
                    // This finds "Blue Shirt" from "Shirt Blue"
                    if (count($keywords) > 1) {
                        $q->orWhere(function ($subQ) use ($keywords) {
                            foreach ($keywords as $word) {
                                // Each word must appear in at least one of these columns
                                $subQ->where(function ($wordMatch) use ($word) {
                                    $wordMatch->where('name', 'like', "%$word%")
                                        ->orWhere('description', 'like', "%$word%")
                                        ->orWhere('brand', 'like', "%$word%")
                                        ->orWhere('custom_attributes', 'like', "%$word%");
                                });
                            }
                        });
                    }
                });
            }

            $min = $request->get('min');
            if ($min !== null && is_numeric($min)) {
                $query->where(function ($q) use ($min) {
                    $q->whereRaw('COALESCE(discount_price, price) >= ?', [$min]);
                });
            }

            $max = $request->get('max');
            if ($max !== null && is_numeric($max)) {
                $query->where(function ($q) use ($max) {
                    $q->whereRaw('COALESCE(discount_price, price) <= ?', [$max]);
                });
            }

            // Sorting
            $sort = $request->get('sort', 'new');
            switch ($sort) {
                case 'price_asc':
                    $query->orderByRaw('COALESCE(discount_price, price) ASC');
                    break;
                case 'price_desc':
                    $query->orderByRaw('COALESCE(discount_price, price) DESC');
                    break;
                default:
                    $query->latest();
            }

            $products = $query->paginate(20)->appends($request->query());

            // Get filter options
            $categoriesList = Category::whereHas('products')->pluck('name');
            $brandsList = Product::whereNotNull('brand')
                ->where('brand', '!=', '')
                ->distinct()
                ->pluck('brand');

            if (isset($category) && is_array($category)) {
                if (count($category) == 1) {
                    $title = reset($category); // Use the single category name
                } else {
                    $title = 'Multiple Categories';
                }
            } elseif ($category instanceof Category) {
                // If by chance it is an object (unlikely with new logic but safe)
                $title = $category->name;
            } else {
                $title = 'All Products';
            }

            if ($request->has('q')) {
                $title = 'Search results for "' . $request->q . '"';
            }
        } catch (\Exception $e) {
            // Fallback
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
            $category = null;
            $categoriesList = collect();
            $brandsList = collect();
            $brand = null;
            $min = null;
            $max = null;
            $sort = 'new';
            $title = 'Products (Limited Mode)';
        }

        return view('products', compact(
            'customContent',
            'products',
            'category',
            'categoriesList',
            'brandsList',
            'brand',
            'min',
            'max',
            'sort',
            'title'
        ));
    }

    public function show($slug)
    {
        if (!is_feature_enabled('Ecommerce', true)) {
            return redirect()->route('home')->with('info', 'The E-Commerce store catalog is currently deactivated.');
        }

        try {
            // Get AI customized content
            $customPage = \App\Models\Page::where('slug', 'product-details')->where('is_active', true)->first();
            $customContent = $customPage ? $customPage->content : null;

            $product = Product::where('slug', $slug)
                ->with(['images', 'variants', 'attributes', 'categories', 'reviews.user'])
                ->firstOrFail();

            // Check if product is variable
            $isVariable = $product->product_type === 'variable' && $product->variants->isNotEmpty();

            $bookFormats = collect();
            if ($product->product_type === 'book') {
                $baseName = trim(preg_split('/[-–]/', $product->name)[0]);
                if (!empty($baseName)) {
                    $bookFormats = Product::where('product_type', 'book')
                        ->where('name', 'like', $baseName . '%')
                        ->get();
                }
            }

            // Get related products
            $category = $product->categories->first();
            $relatedProducts = collect();
            if ($category) {
                $relatedProducts = Product::whereHas('categories', function ($q) use ($category) {
                    $q->where('category_id', $category->id);
                })
                    ->where('id', '!=', $product->id)
                    ->where('stock', '>', 0)
                    ->with('images')
                    ->latest()
                    ->limit(6)
                    ->get();
            }

            // Prepare view variables
            $mainImage = $product->image;
            if ($mainImage && strpos($mainImage, 'http') === false) {
                $mainImage = asset('uploads/' . $mainImage);
            }

            $images = $product->images;
            if ($images->isEmpty() && $product->image) {
                $images = collect([
                    (object)[
                        'image_url' => $product->image,
                        'type' => $product->is_cover_video ? 'video' : 'image'
                    ]
                ]);
            }

            $sku = $product->sku;
            $finalPrice = (float) $product->final_price;
            $discountPct = (int) $product->discount_percentage;
            $oldPrice = (float) $product->price;

            // Highlights from attributes or description
            $attributes = $product->attributes;
            $highlights = collect($attributes)->take(5)->map(function ($attr) {
                return $attr->attr_name . ': ' . $attr->attr_value;
            });

            $variants = $product->variants;
            $vendor_name = $product->seller ? $product->seller->shop_name : null;

            // Recently Viewed (Session based)
            $recentlyViewedIds = session()->get('recently_viewed', []);
            if (($key = array_search($product->id, $recentlyViewedIds)) !== false) {
                unset($recentlyViewedIds[$key]);
            }
            array_unshift($recentlyViewedIds, $product->id);
            $recentlyViewedIds = array_slice($recentlyViewedIds, 0, 6);
            session()->put('recently_viewed', $recentlyViewedIds);

            // Filter out current product for the sidebar
            $displayRecentlyViewedIds = array_filter($recentlyViewedIds, function ($id) use ($product) {
                return $id != $product->id;
            });

            $recentlyViewed = collect();
            if (!empty($displayRecentlyViewedIds)) {
                $recentlyViewed = Product::whereIn('id', $displayRecentlyViewedIds)
                    ->with('images')
                    ->get()
                    ->sortBy(function ($p) use ($displayRecentlyViewedIds) {
                        return array_search($p->id, $displayRecentlyViewedIds);
                    });
            }

            // Get reviews
            $reviews = $product->reviews()
                ->where('status', 'approved')
                ->with('user')
                ->latest()
                ->get();

            // Calculate rating average
            $ratingAvg = $reviews->avg('rating');
            $ratingCount = $reviews->count();

            // Check if user can review (must have purchased)
            $canReview = false;
            if (auth()->check()) {
                $canReview = \App\Models\Order::where('user_id', auth()->id())
                    ->where('order_status', 'completed')
                    ->whereHas('items', function ($q) use ($product) {
                        $q->where('product_id', $product->id);
                    })
                    ->exists();
            }

        } catch (\Exception $e) {
            // Very minimal fallback for show page
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                abort(404);
            }

            $product = new Product(['name' => 'Product Details Unavailable', 'description' => 'We are having trouble connecting to the database.']);
            $category = null;
            $isVariable = false;
            $mainImage = 'https://via.placeholder.com/600x600?text=No+Data';
            $images = collect();
            $sku = 'N/A';
            $finalPrice = 0;
            $discountPct = 0;
            $oldPrice = 0;
            $attributes = collect();
            $highlights = collect();
            $variants = collect();
            $vendor_name = 'Unknown';
            $recentlyViewed = collect();
            $relatedProducts = collect();
            $reviews = collect();
            $ratingAvg = 0;
            $ratingCount = 0;
            $canReview = false;
            $bookFormats = collect();
        }

        return view('product', compact(
            'customContent',
            'product',
            'category',
            'isVariable',
            'bookFormats',
            'mainImage',
            'images',
            'sku',
            'finalPrice',
            'discountPct',
            'oldPrice',
            'attributes',
            'highlights',
            'variants',
            'vendor_name',
            'recentlyViewed',
            'relatedProducts',
            'reviews',
            'ratingAvg',
            'ratingCount',
            'canReview'
        ));
    }

    public function quickView($id)
    {
        try {
            $product = Product::with(['images', 'categories', 'seller'])->findOrFail($id);

            // Image Logic
            $imageUrl = $product->image;

            // Prioritize first gallery image if main image is empty
            if (empty($imageUrl) && $product->images->isNotEmpty()) {
                $imageUrl = $product->images->first()->image_url;
            }

            // If image is a path (not a full URL), append asset path.
            // But if it already has http/https, leave it.
            if ($imageUrl && strpos($imageUrl, 'http') === false) {
                $imageUrl = asset('uploads/' . $imageUrl);
            } elseif (empty($imageUrl)) {
                $imageUrl = 'https://via.placeholder.com/400x400?text=No+Image';
            }

            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => number_format($product->price, 2),
                    'discount_price' => $product->discount_price ? number_format($product->discount_price, 2) : null,
                    'discount_percentage' => $product->discount_percentage,
                    'image' => $imageUrl,
                    'category' => $product->categories->first() ? $product->categories->first()->name : 'General',
                    'shop_name' => $product->seller ? $product->seller->shop_name : 'Official Store',
                    'stock' => $product->stock,
                    'link' => route('product.show', $product->slug ?? $product->id),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }
    }

    public function category($id)
    {
        try {
            $category = Category::findOrFail($id);
            $products = Product::whereHas('categories', function ($q) use ($id) {
                $q->where('category_id', $id);
            })
                ->where('stock', '>0')
                ->with('images')
                ->latest()
                ->paginate(20);
        } catch (\Exception $e) {
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                abort(404);
            }
            $category = new Category(['name' => 'Category Unavailable']);
            $products = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        return view('category', compact('category', 'products'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        if (!auth()->check()) {
            return back()->with('error', 'You must be logged in to review.');
        }

        $product = Product::findOrFail($id);
        $user = auth()->user();

        // Server-side verification of purchase
        $hasPurchased = \App\Models\Order::where('user_id', $user->id)
            ->where('order_status', 'completed')
            ->whereHas('items', function ($q) use ($product) {
                $q->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'You can only review products you have purchased and received.');
        }

        // Check for double review
        $exists = \App\Models\Review::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        \App\Models\Review::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'user_name' => $user->name,
            'rating' => $request->rating,
            'title' => $request->title,
            'body' => $request->body,
            'status' => 'pending', // Pending admin approval
        ]);

        return back()->with('success', 'Review submitted successfully! It will appear after approval.');
    }

    public function voteReview(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Please login to vote'], 401);
        }

        $type = $request->input('type'); // 'helpful' or 'not_helpful'
        if (!in_array($type, ['helpful', 'not_helpful'])) {
            return response()->json(['success' => false, 'message' => 'Invalid vote type'], 400);
        }

        try {
            $user = auth()->user();
            $review = \App\Models\Review::findOrFail($id);

            // Check if vote exists
            $existingVote = \App\Models\ReviewVote::where('user_id', $user->id)
                ->where('review_id', $review->id)
                ->first();

            if ($existingVote) {
                if ($existingVote->type === $type) {
                    // Remove vote (toggle off)
                    $existingVote->delete();
                    if ($type === 'helpful') {
                        $review->decrement('helpful_count');
                    } else {
                        $review->decrement('not_helpful_count');
                    }
                } else {
                    // Change vote
                    if ($existingVote->type === 'helpful') {
                        $review->decrement('helpful_count');
                    } else {
                        $review->decrement('not_helpful_count');
                    }

                    $existingVote->update(['type' => $type]);

                    if ($type === 'helpful') {
                        $review->increment('helpful_count');
                    } else {
                        $review->increment('not_helpful_count');
                    }
                }
            } else {
                // Create new vote
                \App\Models\ReviewVote::create([
                    'user_id' => $user->id,
                    'review_id' => $review->id,
                    'type' => $type,
                ]);
                if ($type === 'helpful') {
                    $review->increment('helpful_count');
                } else {
                    $review->increment('not_helpful_count');
                }
            }

            return response()->json([
                'success' => true,
                'helpful_count' => $review->helpful_count,
                'not_helpful_count' => $review->not_helpful_count,
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function ajaxSearch(Request $request)
    {
        $query = $request->get('q');
        $categoryFilter = $request->get('category', 'all');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([]);
        }

        $suggestions = collect();

        // 1. Categories (Only if searching globally)
        if ($categoryFilter === 'all') {
            $categories = Category::where('name', 'like', "%{$query}%")
                ->select('id', 'name', 'slug')
                ->take(3)
                ->get()
                ->map(function ($cat) {
                    return [
                        'name' => 'in ' . $cat->name,
                        'url' => route('products.index', ['category' => $cat->name]),
                        'type' => 'category',
                    ];
                });
            $suggestions = $suggestions->merge($categories);

            // 2. Brands
            $brands = Product::where('brand', 'like', "%{$query}%")
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->distinct()
                ->select('brand')
                ->take(2)
                ->get()
                ->map(function ($p) {
                    return [
                        'name' => $p->brand . ' Brand',
                        'url' => route('products.index', ['brand' => $p->brand]),
                        'type' => 'brand',
                    ];
                });
            $suggestions = $suggestions->merge($brands);
        }

        // 3. Products
        $productQuery = Product::where('stock', '>', 0);

        if ($categoryFilter !== 'all') {
            if (is_numeric($categoryFilter)) {
                $cat = Category::find($categoryFilter);
            } else {
                $cat = Category::where('name', $categoryFilter)->first();
            }

            if ($cat) {
                $productQuery->whereHas('categories', function ($q) use ($cat) {
                    $q->where('categories.id', $cat->id);
                });
            }
        }

        // Unified Search Logic for AJAX
        $keywords = array_filter(explode(' ', $query));

        $resultsQuery = (clone $productQuery)->where(function ($q) use ($query, $keywords) {
            // 1. Exact/Full Phrase Match
            $q->where('name', 'like', "%{$query}%")
                ->orWhere('brand', 'like', "%{$query}%")
                ->orWhere('sku', 'like', "%{$query}%");

            // 2. Keyword Match (ALL keywords)
            if (count($keywords) > 1) {
                $q->orWhere(function ($subQ) use ($keywords) {
                    foreach ($keywords as $word) {
                        $subQ->where(function ($wm) use ($word) {
                            $wm->where('name', 'like', "%{$word}%")
                                ->orWhere('brand', 'like', "%{$word}%")
                                ->orWhere('description', 'like', "%{$word}%")
                                ->orWhere('short_description', 'like', "%{$word}%")
                                ->orWhere('custom_attributes', 'like', "%{$word}%");
                        });
                    }
                });
            }
        });

        // Load images for the results
        $resultsQuery->with('images');

        // Prioritize results that start with the query
        $products = $resultsQuery->take(10)->get()
            ->sortByDesc(function ($p) use ($query) {
                // Heuristic: Give higher score if name starts with query
                return stripos($p->name, $query) === 0 ? 2 : 1;
            })
            ->take(5);

        $products = $products->map(function ($product) {
            $image = $product->image;
            if (empty($image) && $product->images->isNotEmpty()) {
                $image = $product->images->first()->image_url;
            }
            if ($image && strpos($image, 'http') === false) {
                $image = asset('uploads/' . $image);
            } elseif (empty($image)) {
                $image = 'https://via.placeholder.com/50x50?text=No+Img';
            }

            return [
                'name' => $product->name,
                'url' => route('product.show', $product->slug ?? $product->id),
                'type' => 'product',
                'image' => $image,
                'price' => number_format($product->price, 2),
                'discount_price' => $product->discount_price ? number_format($product->discount_price, 2) : null,
            ];
        });

        $suggestions = $suggestions->merge($products);

        return response()->json($suggestions);
    }
}
