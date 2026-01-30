<?php

namespace App\Http\Controllers\Admin;

use App\Models\GameOrder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationSuccessMail;
use Yajra\DataTables\Facades\DataTables;

class GameOrderController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = GameOrder::with(['game', 'user'])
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
                ->addColumn('price', function ($row) {
                    return 'Rp ' . number_format($row->price, 0, ',', '.');
                })
                ->addColumn('order_status', function ($row) {
                    if ($row->order_status == 0) {
                        return '<span class="badge bg-danger text-white">Pending</span>';
                    } elseif ($row->order_status == 1) {
                        return '<span class="badge bg-success text-white">Approved</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-info detail" data-id="' . $row->id . '">Detail</button>';
                    if ($row->order_status == 0) {
                        $html .= '<button type="button" class="btn btn-warning approve" data-id="' . $row->id . '">Approve</button>';
                    }
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['order_status', 'action'])
                ->make(true);
        }

        return view('admin.game-order');
    }

    public function create() {}

    public function store(Request $request) {}

    public function show($id) {
        $gameOrder = GameOrder::with(['game', 'user'])
            ->find($id);

        if (!$gameOrder) {
            return response()->json(['error' => 'Game Order not found.'], 404);
        }

        return response()->json($gameOrder);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {}

    public function destroy($id) {
        try {
            $gameOrder = GameOrder::find($id);

            if (!$gameOrder) {
                return response()->json(['success' => false, 'message' => 'Game Order not found.'], 404);
            }

            $gameOrder->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true, 'message' => 'Game Order deleted successfully.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function approve($id) {
        try {
            $gameOrder = GameOrder::find($id);

            if (!$gameOrder) {
                return response()->json(['success' => false, 'message' => 'Game Order not found.'], 404);
            }

            if ($gameOrder->order_status == 1) {
                return response()->json(['success' => false, 'message' => 'Game Order already approved.'], 400);
            }

            $gameOrder->update([
                'order_status' => 1,
            ]);

            // Send email notification (uncomment if needed)
            // if ($gameOrder->user && $gameOrder->user->email) {
            //     Mail::to($gameOrder->user->email)->send(
            //         new VerificationSuccessMail($gameOrder)
            //     );
            // }

            return response()->json(['success' => true, 'message' => 'Game Order approved successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
