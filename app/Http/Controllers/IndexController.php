<?php

namespace App\Http\Controllers;

use App\Models\Widget;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Partnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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

    public function section()
    {
        return view('section');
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
}
