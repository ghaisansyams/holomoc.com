<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Setting;
use App\Models\GameOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class GameController extends Controller
{
    public function gameRent(Request $request)
    {
        $slug = $request->query('game');

        $game = Game::with('gameImages')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $setting = Setting::where('status', 1)->first();

        return view('game-rent', compact(
            'game',
            'setting',
        ));
    }

    public function gameCheckout(Request $request)
    {
        $slug = $request->query('game');

        $game = Game::with('gameImages')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $setting = Setting::where('status', 1)->first();

        return view('game.checkout', compact(
            'game',
            'setting',
        ));
    }

    public function gameOrder(Request $request)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
        ]);

        $game = Game::where('id', $request->game_id)
            ->where('status', 1)
            ->firstOrFail();

        $orderNumber = 'G-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        try {
            $order = GameOrder::create([
                'order_number' => $orderNumber,
                'game_id' => $game->id,
                'user_id' => Auth::id(),
                'price' => $game->price,
                'order_status' => 0,
                'status' => 1,
            ]);

            $text = "Hi,\n\n";
            $text .= "I would like to purchase the following product:\n\n";
            $text .= "Order Number: {$orderNumber}\n";
            $text .= "Product Name: {$game->name}\n";
            $text .= "Product Price: Rp " . number_format($game->price, 0, ',', '.') . "\n";
            
            $productLink = route('game.detail', ['slug' => $game->slug]);
            $text .= "Product Link: {$productLink}\n\n";
            
            if (auth()->check()) {
                $text .= "Name: " . auth()->user()->name . "\n";
                $text .= "Email: " . auth()->user()->email . "\n";
            }
            
            $setting = Setting::where('status', 1)->latest()->first();
            $phone = $setting->phone;

            if (str_starts_with($phone, '08')) {
                $phone = '62' . substr($phone, 1);
            }

            $url = "https://wa.me/{$phone}?text=" . urlencode($text);

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'url' => $url,
                'message' => 'Order created successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Digital Product Order Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order. Please try again.'
            ], 500);
        }
    }

    public function gameOrderDetail($orderNumber)
    {
        $gameOrder = GameOrder::with(['game.gameImages', 'user'])
            ->where('order_number', $orderNumber)
            ->where('status', 1)
            ->firstOrFail();

        if (auth()->check()) {
            if ($gameOrder->user_id && $gameOrder->user_id !== auth()->id()) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        $setting = Setting::where('status', 1)->first();

        return view('game-order-detail', compact('gameOrder', 'setting'));
    }

    public function gameOrderHistory(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to view your orders.');
        }

        if ($request->ajax()) {
            $data = GameOrder::with(['game.gameImages'])
                ->where('user_id', auth()->id())
                ->where('status', 1)
                ->orderBy('created_at', 'desc');
                
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('game', function ($row) {
                    return $row->game ? $row->game->name : '-';
                })
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format((float) $row->price, 0, ',', '.');
                })
                ->addColumn('order_date', function ($row) {
                    return $row->created_at->format('d M Y');
                })
                ->addColumn('order_status', function ($row) {
                    if($row->order_status == 1) {
                        return '<span class="badge bg-success">Approved</span>';
                    } else {
                        return '<span class="badge bg-warning">Pending</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="text-center">';
                    if($row->order_status == 1) {
                        $html .= '<a href="' . route('digital-product-order.download', ['orderNumber' => $row->order_number]) . '" class="btn btn-success">Download</a>';
                    } else {
                        $html .= '<a href="' . route('game-order-detail', ['orderNumber' => $row->order_number]) . '" class="btn btn-primary">Detail</a>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['product', 'order_status', 'action'])
                ->make(true);
        }

        return view('game-order-history');
    }
}
