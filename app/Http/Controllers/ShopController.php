<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\Category;
use App\Models\Variety;
use App\Models\Review;

class ShopController extends Controller
{
    // Home Page - Updated to use database
    public function index()
    {
        try {
            $featuredProducts = Product::active()->take(6)->get();
        } catch (\Exception $e) {
            // Fallback to mock data if database connection fails
            $featuredProducts = collect($this->getAllProductsFlat())->take(6);
        }
        
        return view('home', compact('featuredProducts'));
    }

    // Show all categories
    public function allCategories()
    {
        $dbCategories = collect([]);
        try {
            $dbCategories = Category::withCount('products')->oldest()->get(); // Changed active scope to show all for now
        } catch (\Exception $e) {
            // DB error, continue
        }
        
        // Mock Data
        $mockCategories = collect($this->getCategories())->map(function($cat) {
            return (object) $cat; // Convert arrays to objects for consistency
        });

        // Merge DB and Mock (Mock first, then DB so new ones appear at the end)
        $categories = $mockCategories->concat($dbCategories);
        
        return view('categories', compact('categories'));
    }

    // Show products in a specific category
    public function categoryProducts($slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();
            $products = $category->products()->oldest()->get();

            // Fallback for legacy products with no category_id
            if ($products->isEmpty()) {
                $products = Product::where('category', $category->slug)
                                   ->orWhere('category', $category->name)
                                   ->oldest()
                                   ->get();
            }
        } catch (\Exception $e) {
            // Fallback to mock data
            $mockCategories = $this->getCategories();
            $category = collect($mockCategories)->firstWhere('slug', $slug);
            $allProducts = $this->getAllProducts();
            $products = collect($allProducts[$slug] ?? []);
        }
        
        return view('category-products', compact('category', 'products'));
    }

    // Show varieties of a specific product
    public function productVarieties($categorySlug, $productId)
    {
        try {
            $product = Product::with(['varieties' => function($query) {
                $query->active();
            }])->findOrFail($productId);
            $category = Category::where('slug', $categorySlug)->first();
            
            // If no varieties exist, create mock varieties for testing
            if ($product->varieties->isEmpty()) {
                $mockVarieties = collect([
                    (object)[
                        'id' => $productId * 10 + 1,
                        'product_id' => $productId,
                        'name' => 'Standard Size',
                        'price' => $product->price,
                        'stock' => 50,
                        'sku' => 'STD-' . $productId,
                        'is_active' => true
                    ],
                    (object)[
                        'id' => $productId * 10 + 2,
                        'product_id' => $productId,
                        'name' => 'Large Size',
                        'price' => $product->price + 5,
                        'stock' => 30,
                        'sku' => 'LRG-' . $productId,
                        'is_active' => true
                    ]
                ]);
                $product->setRelation('varieties', $mockVarieties);
            }
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->with('error', 'Product not found');
        }
        
        return view('product-varieties', compact('product', 'category'));
    }

    // Show single product/variety details
    public function singleProduct($varietyId)
    {
        try {
            $variety = Variety::with(['product.category', 'product.reviews' => function($query) {
                $query->approved()->recent();
            }])->findOrFail($varietyId);
            $product = $variety->product;
            $reviews = $product->reviews;
        } catch (\Exception $e) {
            // Fallback: Create mock variety from product ID
            $productId = floor($varietyId / 10);
            try {
                $product = Product::findOrFail($productId);
                
                // Create mock variety object
                $variety = (object)[
                    'id' => $varietyId,
                    'product_id' => $productId,
                    'name' => ($varietyId % 10 == 1) ? 'Standard Size' : 'Large Size',
                    'price' => $product->price + (($varietyId % 10 == 2) ? 5 : 0),
                    'stock' => 50,
                    'sku' => 'VAR-' . $varietyId,
                    'is_active' => true
                ];
                
                // Get reviews from session
                $reviews = collect(session()->get('product_reviews', []))
                    ->where('product_id', $productId)
                    ->map(function($review) {
                        return (object)[
                            'reviewer_name' => $review['user_name'] ?? 'Guest',
                            'reviewer_email' => $review['email'] ?? null,
                            'rating' => $review['rating'] ?? 5,
                            'comment' => $review['comment'],
                            'created_at' => now(),
                        ];
                    });
                    
            } catch (\Exception $e2) {
                return redirect()->route('home')->with('error', 'Product not found');
            }
        }
        
        return view('single-product', compact('variety', 'product', 'reviews'));
    }

    // Single Product Page - Direct access without variety
    public function product($id)
    {
        $product = null;
        
        try {
            $product = Product::find($id);
            
            // If not found in database, try mock data
            if (!$product) {
                $allProducts = $this->getAllProductsFlat();
                $productArray = collect($allProducts)->firstWhere('id', (int)$id);
                if ($productArray) {
                    $product = (object) $productArray;
                }
            }
        } catch (\Exception $e) {
            // Fallback to mock data
            $allProducts = $this->getAllProductsFlat();
            $productArray = collect($allProducts)->firstWhere('id', (int)$id);
            if ($productArray) {
                $product = (object) $productArray;
            }
        }

        if (!$product) {
            return redirect()->route('categories.index')->with('error', 'Product not found');
        }

        // Create a default variety object for single product view
        $variety = (object)[
            'id' => $id,
            'product_id' => $id,
            'name' => 'Standard',
            'price' => is_object($product) ? $product->price : $product['price'],
            'stock' => 100,
            'sku' => 'PROD-' . $id,
            'is_active' => true
        ];

        // If $product is an Eloquent model, load approved recent reviews from DB
        if ($product instanceof Product) {
            $reviews = $product->reviews()->approved()->recent()->get();
        } else {
            $reviews = $this->getReviewsForProduct($id);
        }

        return view('single-product', compact('product', 'variety', 'reviews'));
    }

    /**
     * Add to Cart method: Uses database (Eloquent object) or mock data (cast to object).
     * @param int $id
     */
    public function addToCart($id)
    {
        $product = null;
        
        try {
            // Fetch product from database
            $product = Product::find($id);
            
            // If not found in database, try mock data
            if (!$product) {
                $allProducts = $this->getAllProductsFlat();
                $mockProduct = collect($allProducts)->firstWhere('id', (int)$id);
                if ($mockProduct) {
                    $product = (object) $mockProduct;
                }
            }
        } catch (\Exception $e) {
            // Fallback to mock data
            $allProducts = $this->getAllProductsFlat();
            $mockProduct = collect($allProducts)->firstWhere('id', (int)$id);
            if ($mockProduct) {
                $product = (object) $mockProduct;
            }
        }

        if (!$product) {
            session()->flash('error', 'Product not found.');
            return redirect()->back();
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->flash('success', $product->name . ' quantity increased!');
        } else {
            $cart[$id] = [
                'id' => $product->id, 
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image ?? 'default_image.jpg',
                'quantity' => 1
            ];
            session()->flash('success', $product->name . ' added to cart successfully!');
        }

        session(['cart' => $cart]);
        return redirect()->route('cart.index');
    }


    public function submitReview(Request $request, $productId)
    {
        $request->validate([
            'reviewer_name' => 'nullable|string|max:255',
            'comment' => 'required|string'
        ]);

        $reviewerName = $request->reviewer_name ?? 'Anonymous';

        try {
            Review::create([
                'product_id' => $productId,
                'user_id' => auth()->id(),
                'reviewer_name' => $reviewerName,
                'reviewer_email' => null,
                'rating' => 5,
                'comment' => $request->comment,
                'is_approved' => true // Auto-approve for now
            ]);

            return redirect()->back()->with('success', 'Thank you for your review!');
        } catch (\Exception $e) {
            // Fallback to session storage
            $reviews = session()->get('product_reviews', []);
            $reviews[] = [
                'product_id' => $productId,
                'user_name' => $reviewerName,
                'comment' => $request->comment,
                'rating' => 5,
                'date' => now()->format('Y-m-d')
            ];
            session()->put('product_reviews', $reviews);
            
            return redirect()->back()->with('success', 'Thank you for your review!');
        }
    }


    public function contact()
    {
        return view('contact');
    }

    public function submitContactForm(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);
        session()->flash('success', 'Thank you for contacting us! We will get back to you soon.');

        return redirect()->route('contact.show');
    }

    // Cart Page
    public function cart()
    {
        $cartItems = session()->get('cart', []);
        $total = $this->calculateTotal($cartItems);

        return view('cart', compact('cartItems', 'total'));
    }

    // *** The previous duplicate addToCart function was here and has been removed. ***

    public function updateCart(Request $request)
    {
        $id = $request->input('id');
        $newQuantity = (int) $request->input('quantity');

        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            if ($newQuantity > 0) {
                // Quantity update karein
                $cart[$id]['quantity'] = $newQuantity;
                Session::flash('success', $cart[$id]['name'] . ' quantity updated!');
            } else {
                unset($cart[$id]);
                Session::flash('success', 'Product removed successfully!');
            }

            session(['cart' => $cart]);
        }
        return redirect()->route('cart.index');
    }

    public function removeFromCart(Request $request)
    {
        $id = $request->input('id');
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $productName = $cart[$id]['name'];
            unset($cart[$id]);
            session(['cart' => $cart]);
            Session::flash('success', $productName . ' removed from cart!');
        }
        return redirect()->route('cart.index');
    }

    public static function getCartCount(): int
    {
        $cart = session()->get('cart', []);
        $count = 0;
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function checkout()
    {
        $cartItems = session()->get('cart', []);
    
        $total = $this->calculateTotal($cartItems);

        if (empty($cartItems)) {
            Session::flash('error', 'Your cart is empty. Please add items before checking out.');
            return redirect()->route('cart.index');
        }

        return view('checkout', compact('cartItems', 'total'));
    }

    /**
     * Process the checkout submission (AJAX ).
     */
    public function processCheckout(Request $request)
    {
        // Minimal validation (expand as needed)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:1000',
            'city' => 'required|string|max:255',
            'zip' => 'required|string|max:50',
        ]);

        // In a real app you'd create an Order record, process payment, send emails, etc.
        // For now we'll clear the cart and return success.
        session()->forget('cart');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Order placed successfully!']);
        }

        Session::flash('success', 'Order placed successfully!');
        return redirect()->route('home');
    }

    private function calculateTotal($cartItems)
    {
        return array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
    }

    private function getReviewsForProduct($productId)
    {
        $allReviews = session()->get('product_reviews', []);
        return collect($allReviews)->where('product_id', (int)$productId)->values()->all();
    }

    private function getCategories()
    {
        return [
            ['slug' => 'pens', 'name' => 'Pens & Nibs', 'image' => 'images/pen_3.jpg'],
            ['slug' => 'inks', 'name' => 'Inks & Pigments', 'image' => 'images/ink_2.jpg'],
            ['slug' => 'kits', 'name' => 'Starter Kits', 'image' => 'images/starter_kit_2.jpg'],
            ['slug' => 'paper', 'name' => 'Smooth Paper Pad', 'image' => 'images/Smooth_Paper_Pad.jpg'],
        ];
    }

    private function getAllProducts()
    {
        return [
            'pens' => [
                ['id'=>1,'name'=>'Beginner Pen','price'=>15,'image'=>'images/Classic_Dip_Pen_Set.webp'],
                ['id'=>2,'name'=>'Beginner Pen 2','price'=>15,'image'=>'images/Pen_3.jpg'],
            ],
            'inks' => [
                ['id'=>3,'name'=>'Royal Blue Ink','price'=>12,'image'=>'images/Vibrant_Ink_Collection.webp'],
                ['id'=>4,'name'=>'Crimson Red Ink','price'=>14,'image'=>'images/ink_2.jpg'],
            ],
            'kits' => [
                ['id'=>5,'name'=>'Calligraphy Starter Kit','price'=>50,'image'=>'images/starter_kit_2.jpg'],
                ['id'=>6,'name'=>'Calligraphy Brush Kit','price'=>55,'image'=>'images/Calligraphy_Starter_Kit.avif'],
            ],
            'paper' => [
                ['id'=>7,'name'=>'Paper Pad A','price'=>15,'image'=>'images/Smooth_Paper_Pad.jpg'],
                ['id'=>8,'name'=>'Paper Pad B','price'=>18,'image'=>'images/paper_2.jpg'],
            ],
        ];
    }

    private function getAllProductsFlat()
    {
        $allProducts = [];
        foreach($this->getAllProducts() as $category => $products){
            $allProducts = array_merge($allProducts, $products);
        }
        return $allProducts;
    }
    public function search(Request $request)
    {
        $query = trim((string) $request->input('query'));

        // Allow single-character searches (e.g., 'p') but ignore empty queries
        if ($query === '' || strlen($query) < 1) {
            return response()->json([]);
        }

        $queryLower = strtolower($query);

        // 1. Search Database
        $dbProducts = Product::where('name', 'LIKE', "%{$query}%")
                           ->orWhere('category', 'LIKE', "%{$query}%")
                           ->orWhereHas('category', function($q) use ($query) {
                               $q->where('name', 'LIKE', "%{$query}%");
                           })
                           ->take(5)
                           ->get()
                           ->map(function($product) {
                               // Fix image path for DB products
                               $image = $product->image ?? 'images/default.jpg';
                               if (!str_starts_with($image, 'images/')) {
                                   $image = 'storage/' . $image;
                               }
                               
                               return [
                                   'id' => $product->id,
                                   'name' => $product->name,
                                   'price' => number_format($product->price, 2),
                                   'image' => asset($image),
                                   'url' => route('product.show', $product->id),
                                   'source' => 'db'
                               ];
                           });

        // 2. Search Mock Data
        $mockProducts = collect($this->getAllProductsFlat())
            ->filter(function($product) use ($queryLower) {
                // Check name
                if (str_contains(strtolower($product['name']), $queryLower)) return true;
                // Check category (if available in mock structure, mainly grouped by keys in getAllProducts)
                return false;
            })
            ->map(function($product) {
                return [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => number_format($product['price'], 2),
                    'image' => asset($product['image']),
                    'url' => route('product.show', $product['id']),
                    'source' => 'mock'
                ];
            });

        // 3. Merge and Limit
        $results = $dbProducts->concat($mockProducts)->take(5);

        return response()->json($results->values());
    }
}