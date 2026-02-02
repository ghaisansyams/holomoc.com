<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameRent;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class GameRentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = GameRent::with(['game', 'user'])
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
                ->rawColumns(['order_status', 'action'])
                ->make(true);
        }

        return view('admin.game-rent');
    }

    public function show($id)
    {
        $gameRent = GameRent::with(['game', 'game.images', 'user'])->find($id);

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
        $gameRent = GameRent::find($id);

        if (!$gameRent) {
            return response()->json(['success' => false, 'message' => 'Game Rent not found.'], 404);
        }

        if ($gameRent->order_status == 1) {
            return response()->json(['success' => false, 'message' => 'Game Rent already approved.'], 400);
        }

        $gameRent->update(['order_status' => 1]);

        // Send email notification (uncomment if needed)
        // if ($gameRent->user && $gameRent->user->email) {
        //     Mail::to($gameRent->user->email)->send(
        //         new OrderApprovedMail($gameRent)
        //     );
        // }

        return response()->json(['success' => true, 'message' => 'Game Rent approved successfully.']);
    }
}