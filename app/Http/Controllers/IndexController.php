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

    public function sections($section)
    {
        $section = Section::where('slug', $section)->firstOrFail();

        if (request()->wantsJson()) {
            $search = request('search', '');
            $sort = request('sort', 'desc');

            $products = Product::where('status', 1)
                ->whereHas('category', function ($q) use ($section) {
                    $q->where('section_id', $section->id);
                })
                ->with(['images', 'category.section'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(12);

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

        return view('sections', compact('section'));
    }

    public function products($section, $category)
    {
        $section = Section::where('slug', $section)->firstOrFail();

        $category = Category::where('slug', $category)
            ->where('section_id', $section->id)
            ->firstOrFail();

        if (request()->wantsJson()) {
            $search = request('search', '');
            $sort = request('sort', 'desc');

            $products = Product::where('status', 1)
                ->where('category_id', $category->id)
                ->with(['images', 'category.section'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(16);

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

        return view('products', compact('section', 'category'));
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
            'phone_number' => 'required',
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
                'phone_number' => $request->phone_number,
                'message' => $request->message,
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        try {
            Mail::send('emails.inquiry', [
                'customerName' => $request->name,
                'customerEmail' => $request->email,
                'customerPhoneNumber' => $request->phone_number,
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
        $text .= "Phone Number : {$request->phone_number}\n\n";
        $text .= "Message :\n{$request->message}";

        $setting = Setting::where('status', 1)->latest()->first();
        $phoneNumber = $setting->phone_number;

        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);

        $url = "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($text);

        return response()->json([
            'success' => true,
            'url' => $url,
            'message' => 'Inquiry saved successfully'
        ]);
    }

    public function digitalProducts()
    {
        if (request()->wantsJson()) {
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
}
