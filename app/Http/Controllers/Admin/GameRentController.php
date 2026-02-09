<?php

namespace App\Http\Controllers\Admin;

use App\Models\GameRent;
use Illuminate\Http\Request;
use App\Mail\GameRentApprovedMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class GameRentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = GameRent::with(['game.equipments', 'user'])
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
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . ($row->game ? $row->game->name : 'Game Rent') . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['order_status', 'price', 'action'])
                ->make(true);
        }

        return view('admin.game-rent');
    }

    public function show($id)
    {
        $gameRent = GameRent::with(['game', 'game.images', 'game.equipments', 'user'])->find($id);

        if (!$gameRent) {
            return response()->json(['error' => 'Game Rent not found.'], 404);
        }

        return response()->json($gameRent);
    }

    public function destroy($id)
    {
        $gameRent = GameRent::find($id);

        if (!$gameRent) {
            return response()->json(['success' => false, 'message' => 'Game Rent not found.'], 404);
        }

        $gameRent->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Game Rent deleted successfully.']);
    }

    public function approve($id)
    {
        $gameRent = GameRent::with(['game', 'user'])->find($id);

        if (!$gameRent) {
            return response()->json(['success' => false, 'message' => 'Game Rent not found.'], 404);
        }

        if ($gameRent->order_status == 1) {
            return response()->json(['success' => false, 'message' => 'Game Rent already approved.'], 400);
        }

        $gameRent->update(['order_status' => 1]);

        // Send email notification
        if ($gameRent->user && $gameRent->user->email) {
            Mail::to($gameRent->user->email)->send(new GameRentApprovedMail($gameRent));
        }

        return response()->json([
            'success' => true, 
            'message' => 'Game Rent approved successfully.'
        ]);
    }
}