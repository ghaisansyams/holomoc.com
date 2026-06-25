<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\DigitalProduct;
use App\Models\DigitalProductOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DigitalProductController extends Controller
{
    public function digitalProducts()
    {
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_digital_products) {
            return view('unavailable');
        }

        if (request()->wantsJson()) {
            $search = request('search', '');
            $sort = request('sort', 'desc');

            $digitalProducts = DigitalProduct::where('status', 1)
                ->with(['images'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(16);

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
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_digital_products) {
            return view('unavailable');
        }

        $digitalProduct = DigitalProduct::where('slug', $slug)
            ->where('status', 1)
            ->with(['images'])
            ->firstOrFail();

        $hasPurchased = false;

        if (Auth::check()) {
            $hasPurchased = DigitalProductOrder::where('digital_product_id', $digitalProduct->id)
                ->where('user_id', Auth::id())
                ->where('status', 1)
                ->where('order_status', 1)
                ->exists();
        }

        return view('digital-product-detail', compact('digitalProduct', 'hasPurchased'));
    }

    public function digitalProductCheckout(Request $request)
    {
        $slug = $request->query('digital-product');

        $digitalProduct = DigitalProduct::with('images', 'format')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $setting = Setting::where('status', 1)->first();

        return view('digital-product-checkout', compact('digitalProduct', 'setting'));
    }

    public function digitalProductCheckoutPost(Request $request)
    {
        $request->validate([
            'digital_product_id' => 'required|exists:digital_products,id',
        ]);

        $digitalProduct = DigitalProduct::where('id', $request->digital_product_id)
            ->where('status', 1)
            ->firstOrFail();

        $orderNumber = 'DP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        try {
            DigitalProductOrder::create([
                'order_number' => $orderNumber,
                'digital_product_id' => $digitalProduct->id,
                'user_id' => Auth::id(),
                'price' => $digitalProduct->price,
                'status' => 1,
            ]);

            $text = "Hi,\n\n";
            $text .= "I would like to purchase the following digital product:\n\n";
            $text .= "Order Number: {$orderNumber}\n";
            $text .= "Product Name: {$digitalProduct->name}\n";
            $text .= "Price: Rp " . number_format((int) $digitalProduct->price, 0, ',', '.') . "\n";
            
            $productLink = route('digital-product-detail', ['slug' => $digitalProduct->slug]);
            $text .= "Product Link: {$productLink}\n\n";
            
            if (auth()->check()) {
                $text .= "Customer Name: " . auth()->user()->name . "\n";
                $text .= "Customer Email: " . auth()->user()->email . "\n";
            }
            
            $text .= "\nI'm ready to complete the payment.";

            $setting = Setting::where('status', 1)->latest()->first();
            $phoneNumber = $setting->phone_number;

            $phone = preg_replace('/[^0-9]/', '', $phoneNumber);

            $url = "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($text);

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'url' => $url,
                'message' => 'Order created successfully'
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function digitalProductOrderHistory(Request $request)
    {
        if ($request->ajax()) {
            $data = DigitalProductOrder::with(['digitalProduct', 'user'])
                ->where('user_id', Auth::id())
                ->where('status', 1)
                ->orderBy('created_at', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('order_number', function ($row) {
                    return $row->order_number ?? '-';
                })
                ->addColumn('digital_product', function ($row) {
                    return $row->digitalProduct ? $row->digitalProduct->name : '-';
                })
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format((int) $row->price, 0, ',', '.');
                })
                ->addColumn('order_status', function ($row) {
                    if ($row->order_status == 0) {
                        return '<span class="badge bg-danger text-white">Pending</span>';
                    } elseif ($row->order_status == 1) {
                        return '<span class="badge bg-success text-white">Approved</span>';
                    }
                    return '-';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div style="display: flex; flex-wrap: nowrap; gap: 3px;">';
                    $html .= '<a href="' . route('digital-product-order-detail', $row->order_number) . '" class="btn btn-info btn-sm">Detail</a>';
                    if ($row->order_status != 1) {
                        $html .= '<button type="button" class="btn btn-danger btn-sm delete" data-id="' . $row->id . '" data-order-number="' . ($row->order_number ?? '-') . '">Delete</button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['order_status', 'price', 'action'])
                ->make(true);
        }

        return view('digital-product-order-history');
    }

    public function digitalProductOrderDetail($orderNumber)
    {
        $order = DigitalProductOrder::with(['digitalProduct.images', 'user'])
            ->where('order_number', $orderNumber)
            ->where('status', 1)
            ->firstOrFail();

        if (auth()->check()) {
            if ($order->user_id && $order->user_id !== auth()->id()) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        $setting = Setting::where('status', 1)->first();

        return view('digital-product-order-detail', compact('order', 'setting'));
    }

    public function digitalProductOrderDestroy($id)
    {
        $digitalProductOrder = DigitalProductOrder::where('user_id', Auth::id())
            ->find($id);

        if (!$digitalProductOrder) {
            return response()->json(['success' => false, 'message' => 'Digital Product Order not found.'], 404);
        }

        $digitalProductOrder->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Digital Product Order deleted successfully.']);
    }
}
