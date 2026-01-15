<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Section;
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

        return view('quote', compact('product'));
    }
}
