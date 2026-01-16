<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index() {
        return view('index');
    }

    public function product($section, $category)
    {
        $section = Section::where('slug', $section)->firstOrFail();

        $category = Category::where('slug', $category)
            ->where('section_id', $section->id)
            ->firstOrFail();

        $products = Product::where('status', 1)
            ->where('category_id', $category->id)
            ->with(['images', 'category.section'])
            ->orderBy('created_at', 'DESC')
            ->paginate(9);

        return view('product', compact(
            'products',
            'section',
            'category'
        ));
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

    public function quote(Request $request)
    {
        $product = null;

        if ($request->has('product')) {
            $product = Product::with('images')
                ->where('slug', $request->product)
                ->where('status', 1)
                ->first();
        }

        $setting = Setting::where('status', 1)->orderBy('created_at', 'DESC')->first();

        return view('quote', compact(
            'product',
            'setting',
        ));
    }

    public function whatsapp(Request $request)
    {
        $text = "Hi,\n\n";
        $text .= "I would like to inquire about the following product :\n\n";

        if ($request->product) {
            $product = Product::with(['category.section', 'images'])
                ->where('slug', $request->product)
                ->first();

            if ($product) {
                $productLink = route('product-detail', [
                    'section'  => $product->category->section->slug,
                    'category' => $product->category->slug,
                    'slug'     => $product->slug,
                ]);

                $text .= "Product Name: {$product->name}\n";
                $text .= "Product Link: {$productLink}\n";
            }
        }

        $text .= "Name : {$request->name}\n";
        $text .= "Email : {$request->email}\n";
        $text .= "Phone : {$request->phone}\n\n";
        $text .= "Message :\n{$request->message}";

        $setting = Setting::where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->first();

        $phone = $setting->phone;

        if (str_starts_with($phone, '08')) {
            $phone = '62' . substr($phone, 1);
        }

        return redirect()->away(
            "https://wa.me/{$phone}?text=" . urlencode($text)
        );
    }
}
