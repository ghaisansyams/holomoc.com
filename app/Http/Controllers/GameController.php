<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Setting;
use App\Models\GameRent;
use App\Models\GameOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class GameController extends Controller
{
    public function games()
    {
        if (request()->ajax()) {
            $games = Game::where('status', 1)
                ->with(['images'])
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
            ->with(['images'])
            ->firstOrFail();

        $hasPurchased = false;

        if (Auth::check()) {
            $hasPurchased = GameOrder::where('game_id', $game->id)
                ->where('user_id', Auth::id())
                ->where('status', 1)
                ->where('order_status', 1)
                ->exists();
        }

        return view('game-detail', compact(
            'game',
            'hasPurchased'
        ));
    }
    
    public function gameCheckout(Request $request)
    {
        $slug = $request->query('game');

        $game = Game::with('images')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $setting = Setting::where('status', 1)->first();

        return view('game-checkout', compact(
            'game',
            'setting',
        ));
    }

    public function gameCheckoutPost(Request $request)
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
            
            $productLink = route('game-detail', ['slug' => $game->slug]);
            $text .= "Product Link: {$productLink}\n\n";
            
            if (auth()->check()) {
                $text .= "Name: " . auth()->user()->name . "\n";
                $text .= "Email: " . auth()->user()->email . "\n";
            }
            
            $setting = Setting::where('status', 1)->latest()->first();
            $phoneNumber = $setting->phone_number;

            if (str_starts_with($phoneNumber, '08')) {
                $phoneNumber = '62' . substr($phoneNumber, 1);
            }

            $url = "https://wa.me/{$phoneNumber}?text=" . urlencode($text);

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'url' => $url,
                'message' => 'Order created successfully',
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order. Please try again.'
            ], 500);
        }
    }

    public function gameOrderHistory(Request $request)
    {
        if ($request->ajax()) {
            $data = GameOrder::with(['game', 'user'])
                ->where('user_id', Auth::id())
                ->where('status', 1)
                ->orderBy('created_at', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('order_number', function ($row) {
                    return $row->order_number ?? '-';
                })
                ->addColumn('game', function ($row) {
                    return $row->game ? $row->game->name : '-';
                })
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format($row->price, 0, ',', '.');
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
                    $html .= '<a href="' . route('game-order-detail', $row->order_number) . '" class="btn btn-info btn-sm">Detail</a>';
                    if ($row->order_status != 1) {
                        $html .= '<button type="button" class="btn btn-danger btn-sm delete" data-id="' . $row->id . '" data-name="' . ($row->game->name ?? '-') . '">Delete</button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['order_status', 'price', 'action'])
                ->make(true);
        }

        return view('game-order-history');
    }

    public function gameOrderDetail($orderNumber)
    {
        $order = GameOrder::with(['game.images', 'user'])
            ->where('order_number', $orderNumber)
            ->where('status', 1)
            ->firstOrFail();

        if (auth()->check()) {
            if ($order->user_id && $order->user_id !== auth()->id()) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        $setting = Setting::where('status', 1)->first();

        return view('game-order-detail', compact('order', 'setting'));
    }

    public function gameOrderDestroy($id)
    {
        $gameOrder = GameOrder::where('user_id', Auth::id())
            ->find($id);

        if (!$gameOrder) {
            return response()->json(['success' => false, 'message' => 'Game Order not found.'], 404);
        }

        $gameOrder->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Game Order deleted successfully.']);
    }

    public function gameRent(Request $request)
    {
        $slug = $request->query('game');

        $game = Game::with('images')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $setting = Setting::where('status', 1)->first();

        return view('game-rent', compact(
            'game',
            'setting',
        ));
    }

    public function gameRentPost(Request $request)
    {
        $request->validate([
            'game_id' => 'nullable|exists:games,slug',
            'name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'venue' => 'required',
            'message' => 'required',
        ]);

        $gameId = null;
        $game = null;

        if ($request->game_id) {
            $game = Game::with(['images'])
                ->where('slug', $request->game_id)
                ->where('status', 1)
                ->first();
            
            if ($game) {
                $gameId = $game->id;
            }
        }

        try {
            $orderNumber = 'G-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            GameRent::create([
                'order_number' => $orderNumber,
                'game_id' => $gameId,
                'user_id' => Auth::id(),
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'venue' => $request->venue,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'message' => $request->message,
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        $text = "Hi,\n\n";
        $text .= "I would like to inquire about the following:\n\n";

        if ($game) {
            $gameLink = route('game-detail', [
                'slug' => $game->slug,
            ]);

            $text .= "Game Name : {$game->name}\n";
            $text .= "Game Link : {$gameLink}\n\n";
        }

        $text .= "Name : {$request->name}\n";
        $text .= "Email : {$request->email}\n";
        $text .= "Phone Number : {$request->phone_number}\n";
        $text .= "Start Date : {$request->start_date}\n";
        $text .= "End Date : {$request->end_date}\n";
        $text .= "Venue : {$request->venue}\n\n";
        $text .= "Message :\n{$request->message}";

        $setting = Setting::where('status', 1)->latest()->first();
        $phoneNumber = $setting->phone_number;

        if (str_starts_with($phoneNumber, '08')) {
            $phoneNumber = '62' . substr($phoneNumber, 1);
        }

        $url = "https://wa.me/{$phoneNumber}?text=" . urlencode($text);

        return response()->json([
            'success' => true,
            'order_number' => $orderNumber,
            'url' => $url,
            'message' => 'Game rent saved successfully'
        ]);
    }

    public function gameRentHistory(Request $request)
    {
        if ($request->ajax()) {
            $data = GameRent::with(['game', 'user'])
                ->where('user_id', Auth::id())
                ->where('status', 1)
                ->orderBy('created_at', 'DESC');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('order_number', function ($row) {
                    return $row->order_number ?? '-';
                })
                ->addColumn('game', function ($row) {
                    return $row->game ? $row->game->name : '-';
                })
                ->addColumn('start_date', function ($row) {
                    return $row->start_date ?? '-';
                })
                ->addColumn('end_date', function ($row) {
                    return $row->end_date ?? '-';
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
                    $html .= '<a href="' . route('game-rent-detail', $row->order_number) . '" class="btn btn-info btn-sm">Detail</a>';
                    if ($row->order_status != 1) {
                        $html .= '<button type="button" class="btn btn-danger btn-sm delete" data-id="' . $row->id . '" data-name="' . ($row->game->name ?? '-') . '">Delete</button>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['order_status', 'action'])
                ->make(true);
        }

        return view('game-rent-history');
    }

    public function gameRentDetail($orderNumber)
    {
        $order = GameRent::with(['game.images', 'user'])
            ->where('order_number', $orderNumber)
            ->where('status', 1)
            ->firstOrFail();

        if (auth()->check()) {
            if ($order->user_id && $order->user_id !== auth()->id()) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        $setting = Setting::where('status', 1)->first();

        return view('game-rent-detail', compact('order', 'setting'));
    }

    public function gameRentDestroy($id)
    {
        $gameRent = GameRent::where('user_id', Auth::id())
            ->find($id);

        if (!$gameRent) {
            return response()->json(['success' => false, 'message' => 'Game Rent not found.'], 404);
        }

        $gameRent->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Game Rent deleted successfully.']);
    }
}
