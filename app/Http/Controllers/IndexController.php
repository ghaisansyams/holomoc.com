<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Widget;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Partnership;
use Illuminate\Http\Request;
use App\Models\DigitalProduct;
use App\Models\DigitalProductOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class IndexController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 1)
            ->with(['category.section', 'category', 'images'])
            ->inRandomOrder()
            ->limit(4)
            ->get();
        
        $services = Service::where('status', 1)
            ->inRandomOrder()
            ->limit(8)
            ->get();
        
        $partnerships = Partnership::where('status', 1)
            ->get();
            
        $widgets = Widget::where('status', 1)
            ->take(8)
            ->get();

        return view('index', compact(
            'products',
            'services',
            'partnerships',
            'widgets',
        ));
    }

    public function section($section)
    {
        $section = Section::where('slug', $section)->firstOrFail();

        if (request()->ajax()) {
            $products = Product::where('status', 1)
                ->whereHas('category', function ($q) use ($section) {
                    $q->where('section_id', $section->id);
                })
                ->with(['images', 'category.section'])
                ->inRandomOrder()
                ->paginate(1);

            return response()->json([
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ]
            ]);
        }

        return view('section', compact('section'));
    }

    public function product($section, $category)
    {
        $section = Section::where('slug', $section)->firstOrFail();

        $category = Category::where('slug', $category)
            ->where('section_id', $section->id)
            ->firstOrFail();

        if (request()->ajax()) {
            $products = Product::where('status', 1)
                ->where('category_id', $category->id)
                ->with(['images', 'category.section'])
                ->orderBy('created_at', 'DESC')
                ->paginate(1);

            return response()->json([
                'products' => $products->items(),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'per_page' => $products->perPage(),
                    'total' => $products->total(),
                ]
            ]);
        }

        return view('product', compact('section', 'category'));
    }

    public function productDetail($section, $category, $slug)
    {
        $section = Section::where('slug', $section)->firstOrFail();

        $category = Category::where('slug', $category)
            ->where('section_id', $section->id)
            ->firstOrFail();

        $product = Product::where('slug', $slug)
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->with(['images', 'category.section'])
            ->firstOrFail();

        return view('product-detail', compact(
            'section',
            'category',
            'product'
        ));
    }

    public function inquiry(Request $request)
    {
        $product = null;

        if ($request->has('product')) {
            $product = Product::with('images')
                ->where('slug', $request->product)
                ->where('status', 1)
                ->first();
        }

        $setting = Setting::where('status', 1)->orderBy('created_at', 'DESC')->first();

        return view('inquiry', compact(
            'product',
            'setting',
        ));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'product' => 'nullable|exists:products,slug',
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'required',
        ]);

        $product = null;
        $productId = null;
        
        if ($request->product) {
            $product = Product::with(['category.section', 'images'])
                ->where('slug', $request->product)
                ->where('status', 1)
                ->first();
            
            if ($product) {
                $productId = $product->id;
            }
        }

        try {
            Inquiry::create([
                'product_id' => $productId,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'message' => $request->message,
                'is_read' => 0,
                'status' => 1,
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        try {
            Mail::send('emails.inquiry', [
                'customerName' => $request->name,
                'customerEmail' => $request->email,
                'customerPhone' => $request->phone,
                'customerMessage' => $request->message,
                'product' => $product,
            ], function ($message) use ($request) {
                $setting = Setting::where('status', 1)->latest()->first();
                $message->to($setting->email)
                        ->subject('New Product Inquiry from ' . $request->name);
                $message->replyTo($request->email, $request->name);
            });
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        $text = "Hi,\n\n";
        $text .= "I would like to inquire about the following:\n\n";

        if ($product) {
            $productLink = route('product-detail', [
                'section' => $product->category->section->slug,
                'category' => $product->category->slug,
                'slug' => $product->slug,
            ]);

            $text .= "Product Name : {$product->name}\n";
            $text .= "Product Link : {$productLink}\n\n";
        }

        $text .= "Name : {$request->name}\n";
        $text .= "Email : {$request->email}\n";
        $text .= "Phone : {$request->phone}\n\n";
        $text .= "Message :\n{$request->message}";

        $setting = Setting::where('status', 1)->latest()->first();
        $phone = $setting->phone;

        if (str_starts_with($phone, '08')) {
            $phone = '62' . substr($phone, 1);
        }

        $waUrl = "https://wa.me/{$phone}?text=" . urlencode($text);

        return response()->json([
            'success' => true,
            'url' => $waUrl,
            'message' => 'Inquiry saved successfully'
        ]);
    }

    public function games()
    {
        if (request()->ajax()) {
            $games = Game::where('status', 1)
                ->with(['gameImages'])
                ->orderBy('created_at', 'DESC')
                ->paginate(2);

            return response()->json([
                'games' => $games->items(),
                'pagination' => [
                    'current_page' => $games->currentPage(),
                    'last_page' => $games->lastPage(),
                    'per_page' => $games->perPage(),
                    'total' => $games->total(),
                ]
            ]);
        }

        return view('games');
    }

    public function gameDetail($slug)
    {
        $game = Game::where('slug', $slug)
            ->where('status', 1)
            ->with(['gameImages'])
            ->firstOrFail();

        return view('game-detail', compact(
            'game',
        ));
    }

    public function digitalProducts()
    {
        if (request()->ajax()) {
            $digitalProducts = DigitalProduct::where('status', 1)
                ->with(['digitalProductImages'])
                ->orderBy('created_at', 'DESC')
                ->paginate(2);

            return response()->json([
                'digitalProducts' => $digitalProducts->items(),
                'pagination' => [
                    'current_page' => $digitalProducts->currentPage(),
                    'last_page' => $digitalProducts->lastPage(),
                    'per_page' => $digitalProducts->perPage(),
                    'total' => $digitalProducts->total(),
                ]
            ]);
        }

        return view('digital-products');
    }

    public function digitalProductDetail($slug)
    {
        $digitalProduct = DigitalProduct::where('slug', $slug)
            ->where('status', 1)
            ->with(['digitalProductImages'])
            ->firstOrFail();

        return view('digital-product-detail', compact('digitalProduct'));
    }

    public function digitalProductCheckout(Request $request)
    {
        $slug = $request->query('digital-product');

        $digitalProduct = DigitalProduct::with('digitalProductImages')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $setting = Setting::where('status', 1)->first();

        return view('digital-product-checkout', compact(
            'digitalProduct',
            'setting',
        ));
    }

    public function digitalProductOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:digital_products,id',
        ]);

        $digitalProduct = DigitalProduct::where('id', $request->product_id)
            ->where('status', 1)
            ->firstOrFail();

        // Generate unique order number
        $orderNumber = 'DP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        try {
            // Create digital product order
            $order = DigitalProductOrder::create([
                'order_number' => $orderNumber,
                'product_id' => $digitalProduct->id,
                'user_id' => auth()->check() ? auth()->id() : null,
                'price' => $digitalProduct->price,
                'order_status' => 0, // 0 = Pending, 1 = Approved
                'status' => 1,
            ]);

            // Prepare WhatsApp message
            $text = "Hi,\n\n";
            $text .= "I would like to purchase the following digital product:\n\n";
            $text .= "Order Number: {$orderNumber}\n";
            $text .= "Product Name: {$digitalProduct->name}\n";
            $text .= "Price: Rp " . number_format($digitalProduct->price, 0, ',', '.') . "\n";
            
            $productLink = route('digital-product.detail', ['slug' => $digitalProduct->slug]);
            $text .= "Product Link: {$productLink}\n\n";
            
            if (auth()->check()) {
                $text .= "Customer Name: " . auth()->user()->name . "\n";
                $text .= "Customer Email: " . auth()->user()->email . "\n";
            }
            
            $text .= "\nI'm ready to complete the payment.";

            $setting = Setting::where('status', 1)->latest()->first();
            $phone = $setting->phone;

            // Format phone number
            if (str_starts_with($phone, '08')) {
                $phone = '62' . substr($phone, 1);
            }

            $waUrl = "https://wa.me/{$phone}?text=" . urlencode($text);

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'url' => $waUrl,
                'message' => 'Order created successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Digital Product Order Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order. Please try again.'
            ], 500);
        }
    }

    public function viewOrder($orderNumber)
    {
        $order = DigitalProductOrder::with(['digitalProduct.digitalProductImages', 'user'])
            ->where('order_number', $orderNumber)
            ->where('status', 1)
            ->firstOrFail();

        // Check if user is authorized to view this order
        if (auth()->check()) {
            if ($order->user_id && $order->user_id !== auth()->id()) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        $setting = Setting::where('status', 1)->first();

        return view('digital-product-order-detail', compact('order', 'setting'));
    }

    public function orderHistory(Request $request)
    {
        // Require authentication
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to view your orders.');
        }

        if ($request->ajax()) {
            $data = DigitalProductOrder::with(['digitalProduct.digitalProductImages'])
                ->where('user_id', auth()->id())
                ->where('status', 1)
                ->orderBy('created_at', 'desc');
                
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('product', function ($row) {
                    $html = '<div class="d-flex align-items-center">';
                    if($row->digitalProduct->digitalProductImages->count()) {
                        $html .= '<img src="' . asset('storage/' . $row->digitalProduct->digitalProductImages->first()->image) . '" class="img-fluid me-2" style="max-width:50px; max-height:50px; object-fit:contain;">';
                    }
                    $html .= '<div>';
                    $html .= '<div>' . $row->digitalProduct->name . '</div>';
                    $html .= '<small class="text-muted"><a href="' . route('digital-product.detail', ['slug' => $row->digitalProduct->slug]) . '" target="_blank">View Product</a></small>';
                    $html .= '</div></div>';
                    return $html;
                })
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format((float) $row->price, 0, ',', '.');
                })
                ->addColumn('order_date', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->addColumn('order_status', function ($row) {
                    if($row->payment_status == 1) {
                        return '<span class="badge bg-success">Paid</span>';
                    } else {
                        return '<span class="badge bg-warning">Pending</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="text-center">';
                    if($row->payment_verification_status == 1) {
                        $html .= '<a href="' . route('digital-product-order.download', ['orderNumber' => $row->order_number]) . '" class="btn btn-sm btn-success"><i class="bi bi-download"></i> Download</a>';
                    } else {
                        $html .= '<a href="' . route('digital-product-order.view', ['orderNumber' => $row->order_number]) . '" class="btn btn-sm btn-primary"><i class="bi bi-eye"></i> View Detail</a>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['product', 'order_status', 'action'])
                ->make(true);
        }

        return view('digital-product-order-history');
    }

    public function downloadProduct($orderNumber)
    {
        // Require authentication
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to download products.');
        }

        $order = DigitalProductOrder::with('digitalProduct')
            ->where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->where('status', 1)
            ->firstOrFail();

        // Check if order is approved
        if ($order->order_status != 1) {
            return redirect()->route('digital-product-order.history')
                ->with('error', 'This order has not been approved yet. Please wait for admin approval.');
        }

        // Check if product has a file
        if (!$order->digitalProduct->file) {
            return redirect()->route('digital-product-order.history')
                ->with('error', 'Product file is not available.');
        }

        $filePath = storage_path('app/public/' . $order->digitalProduct->file);

        if (!file_exists($filePath)) {
            return redirect()->route('digital-product-order.history')
                ->with('error', 'Product file not found.');
        }

        // Log download activity (optional)
        Log::info('Digital Product Downloaded', [
            'order_number' => $order->order_number,
            'user_id' => auth()->id(),
            'product_id' => $order->digitalProduct->id,
            'downloaded_at' => now()
        ]);

        return response()->download($filePath, $order->digitalProduct->name . '.' . pathinfo($filePath, PATHINFO_EXTENSION));
    }
}
