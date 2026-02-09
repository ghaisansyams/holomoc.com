<?php

namespace App\Http\Controllers\Admin;

use App\Models\License;
use App\Models\GameOrder;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\GameOrderApprovedMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class GameOrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = GameOrder::with(['game', 'user', 'orderEquipments'])
                ->where('status', 1)
                ->orderBy('created_at', 'DESC');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('game', function ($row) {
                    return $row->game ? $row->game->name : '-';
                })
                ->addColumn('user', function ($row) {
                    return $row->user ? $row->user->name : '-';
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y, H:i') : '-';
                })
                ->addColumn('price', function ($row) {
                    $equipmentTotal = $row->orderEquipments ? $row->orderEquipments->sum('equipment_price') : 0;
                    $packagePrice = (int) $row->price + $equipmentTotal;
                    $grandTotal = $packagePrice * $row->quantity;
                    
                    return '<span class="badge bg-success">Rp ' .
                        number_format($grandTotal, 0, ',', '.') .
                    '</span>';
                })
                ->addColumn('order_status', function ($row) {
                    if ($row->order_status == 0) {
                        return '<span class="badge bg-danger text-white">Pending</span>';
                    } elseif ($row->order_status == 1) {
                        return '<span class="badge bg-success text-white">Approved</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px;">';
                    $html .= '<button type="button" class="btn btn-info detail" data-id="' . $row->id . '">Detail</button>';
                    if ($row->order_status == 0) {
                        $html .= '<button type="button" class="btn btn-warning approve" data-id="' . $row->id . '" data-name="' . $row->order_number . '">Approve</button>';
                    }
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->game->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['order_status', 'price', 'action'])
                ->make(true);
        }

        return view('admin.game-order');
    }

    public function show($id)
    {
        $gameOrder = GameOrder::with(['game', 'game.images', 'user', 'license', 'orderEquipments'])->find($id);

        if (!$gameOrder) {
            return response()->json(['error' => 'Game Order not found.'], 404);
        }

        return response()->json($gameOrder);
    }

    public function destroy($id)
    {
        $gameOrder = GameOrder::find($id);

        if (!$gameOrder) {
            return response()->json(['success' => false, 'message' => 'Game Order not found.'], 404);
        }

        $gameOrder->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Game Order deleted successfully.']);
    }

    public function approve($id)
    {
        $gameOrder = GameOrder::with(['game', 'user'])->find($id);

        if (!$gameOrder) {
            return response()->json(['success' => false, 'message' => 'Game Order not found.'], 404);
        }

        if ($gameOrder->order_status == 1) {
            return response()->json(['success' => false, 'message' => 'Game Order already approved.'], 400);
        }

        $gameOrder->update(['order_status' => 1]);

        $licenseKey = $this->generateLicenseKey();

        License::create([
            'game_order_id' => $gameOrder->id,
            'license_key' => $licenseKey,
            'status' => 1
        ]);

        // Send email notification
        if ($gameOrder->user && $gameOrder->user->email) {
            Mail::to($gameOrder->user->email)->send(new GameOrderApprovedMail($gameOrder, $licenseKey));
        }

        return response()->json([
            'success' => true, 
            'message' => 'Game Order approved successfully and license key generated.',
            'license_key' => $licenseKey
        ]);
    }

    private function generateLicenseKey()
    {
        do {
            $key = strtoupper(Str::random(4) . '-' . Str::random(4) . '-' . Str::random(4) . '-' . Str::random(4));
        } while (License::where('license_key', $key)->exists());

        return $key;
    }
}