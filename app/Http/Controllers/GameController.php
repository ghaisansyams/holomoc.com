<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Setting;
use App\Models\GameRent;
use App\Models\GameOrder;
use App\Models\GameOrderEquipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class GameController extends Controller
{
    public function games()
    {
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_games) {
            return view('unavailable');
        }

        if (request()->wantsJson()) {
            $search = request('search', '');
            $sort = request('sort', 'desc');

            $games = Game::where('status', 1)
                ->with(['images'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(16);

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
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_games) {
            return view('unavailable');
        }

        $game = Game::where('slug', $slug)
            ->where('status', 1)
            ->with([
                'images',
                'gameVideos',
                'equipments' => function ($q) {
                    $q->where('status', 1);
                }
            ])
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

        $game = Game::with(['images', 'equipments'])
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
            'quantity' => 'required|integer|min:1',
            'equipments' => 'nullable|array',
            'equipments.*' => 'exists:equipments,id',
        ]);

        $game = Game::where('id', $request->game_id)
            ->where('status', 1)
            ->firstOrFail();

        $orderNumber = 'G-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        try {
            DB::beginTransaction();

            // Create order
            $order = GameOrder::create([
                'order_number' => $orderNumber,
                'game_id' => $game->id,
                'user_id' => Auth::id(),
                'price' => $game->price,
                'quantity' => $request->quantity,
                'order_status' => 0,
                'status' => 1,
            ]);

            // Create order equipments (quantity default 1)
            $equipmentDetails = [];
            $equipmentTotal = 0;
            if ($request->equipments) {
                foreach ($request->equipments as $equipmentId) {
                    $equipment = \App\Models\Equipment::find($equipmentId);
                    if ($equipment) {
                        GameOrderEquipment::create([
                            'game_order_id' => $order->id,
                            'equipment_id' => $equipment->id,
                            'equipment_name' => $equipment->name,
                            'equipment_price' => $equipment->price,
                            'quantity' => 1,
                            'status' => 1,
                        ]);
                        
                        $equipmentDetails[] = [
                            'name' => $equipment->name,
                            'price' => (int) $equipment->price,
                        ];
                        
                        $equipmentTotal += (int) $equipment->price;
                    }
                }
            }

            // Calculate as package: (game + equipment) × quantity
            $packagePrice = (int) $game->price + $equipmentTotal;
            $grandTotal = $packagePrice * $request->quantity;

            // Build WhatsApp message
            $text = "Hi,\n\n";
            $text .= "I would like to purchase the following:\n\n";
            $text .= "Order Number: {$orderNumber}\n";
            $text .= "Product Name: {$game->name}\n\n";
            
            $text .= "Package Details:\n";
            $text .= "- Game: Rp " . number_format((int) $game->price, 0, ',', '.') . "\n";
            
            if (!empty($equipmentDetails)) {
                foreach ($equipmentDetails as $detail) {
                    $text .= "- {$detail['name']}: Rp " . number_format($detail['price'], 0, ',', '.') . "\n";
                }
            }
            
            $text .= "\nPrice per Package: Rp " . number_format($packagePrice, 0, ',', '.') . "\n";
            $text .= "Quantity: {$request->quantity}\n";
            $text .= "Grand Total: Rp " . number_format($grandTotal, 0, ',', '.') . "\n\n";
            
            $productLink = route('game-detail', ['slug' => $game->slug]);
            $text .= "Product Link: {$productLink}\n\n";
            
            if (auth()->check()) {
                $text .= "Customer Name: " . auth()->user()->name . "\n";
                $text .= "Customer Email: " . auth()->user()->email . "\n";
            }
            
            $setting = Setting::where('status', 1)->latest()->first();
            $phoneNumber = $setting->phone_number;

            $phone = preg_replace('/[^0-9]/', '', $phoneNumber);

            $url = "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($text);

            DB::commit();

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'url' => $url,
                'message' => 'Order created successfully',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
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
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y, H:i') : '-';
                })
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format((int) $row->grand_total, 0, ',', '.');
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
        $order = GameOrder::with(['game.images', 'user', 'license', 'orderEquipments.equipment'])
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

        $game = Game::with(['images', 'equipments'])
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
            'game_id' => 'required|exists:games,id',
            'name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'venue' => 'required',
            'message' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $game = Game::with(['equipments'])
            ->where('id', $request->game_id)
            ->where('status', 1)
            ->firstOrFail();

        $orderNumber = 'G-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        try {
            // Calculate equipment total
            $equipmentDetails = [];
            $equipmentTotal = 0;
            
            if ($game->equipments->isNotEmpty()) {
                foreach ($game->equipments as $equipment) {
                    $equipmentDetails[] = [
                        'name' => $equipment->name,
                        'price' => (int) $equipment->price,
                    ];
                    
                    $equipmentTotal += (int) $equipment->price;
                }
            }

            // Calculate as package: (game + equipment) × quantity
            $packagePrice = (int) $game->price + $equipmentTotal;
            $grandTotal = $packagePrice * $request->quantity;

            // Create rent order
            GameRent::create([
                'order_number' => $orderNumber,
                'game_id' => $game->id,
                'user_id' => Auth::id(),
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'venue' => $request->venue,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'message' => $request->message,
                'price' => $game->price,
                'quantity' => $request->quantity,
                'order_status' => 0,
                'status' => 1,
            ]);

            // Build WhatsApp message
            $text = "Hi,\n\n";
            $text .= "I would like to rent the following:\n\n";
            $text .= "Order Number: {$orderNumber}\n";
            $text .= "Game Name: {$game->name}\n\n";
            
            $text .= "Package Details:\n";
            $text .= "- Game: Rp " . number_format((int) $game->price, 0, ',', '.') . "\n";
            
            if (!empty($equipmentDetails)) {
                foreach ($equipmentDetails as $detail) {
                    $text .= "- {$detail['name']}: Rp " . number_format($detail['price'], 0, ',', '.') . "\n";
                }
            }
            
            $text .= "\nPrice per Package: Rp " . number_format($packagePrice, 0, ',', '.') . "\n";
            $text .= "Quantity: {$request->quantity}\n";
            $text .= "Estimated Total: Rp " . number_format($grandTotal, 0, ',', '.') . "\n\n";
            
            $text .= "Rent Details:\n";
            $text .= "Name: {$request->name}\n";
            $text .= "Email: {$request->email}\n";
            $text .= "Phone Number: {$request->phone_number}\n";
            $text .= "Start Date: {$request->start_date}\n";
            $text .= "End Date: {$request->end_date}\n";
            $text .= "Venue: {$request->venue}\n\n";
            $text .= "Message:\n{$request->message}\n\n";
            
            $productLink = route('game-detail', ['slug' => $game->slug]);
            $text .= "Product Link: {$productLink}\n";

            $setting = Setting::where('status', 1)->latest()->first();
            $phoneNumber = $setting->phone_number;

            $phone = preg_replace('/[^0-9]/', '', $phoneNumber);

            $url = "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($text);

            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'url' => $url,
                'message' => 'Rent order created successfully'
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create rent order. Please try again.'
            ], 500);
        }
    }

    public function gameRentHistory(Request $request)
    {
        if ($request->ajax()) {
            $data = GameRent::with(['game.equipments', 'user'])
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
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y, H:i') : '-';
                })
                ->addColumn('start_date', function ($row) {
                    return $row->start_date ? \Carbon\Carbon::parse($row->start_date)->format('d M Y') : '-';
                })
                ->addColumn('end_date', function ($row) {
                    return $row->end_date ? \Carbon\Carbon::parse($row->end_date)->format('d M Y') : '-';
                })
                ->addColumn('price', function ($row) {
                    $equipmentTotal = $row->game && $row->game->equipments ? $row->game->equipments->sum('price') : 0;
                    $packagePrice = (int) $row->price + $equipmentTotal;
                    $grandTotal = $packagePrice * $row->quantity;
                    return 'Rp ' . number_format($grandTotal, 0, ',', '.');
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
                ->rawColumns(['order_status', 'price', 'action'])
                ->make(true);
        }

        return view('game-rent-history');
    }

    public function gameRentDetail($orderNumber)
    {
        $order = GameRent::with(['game.images', 'game.equipments', 'user'])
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