<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DigitalProductOrder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationSuccessMail;
use Yajra\DataTables\Facades\DataTables;

class DigitalProductOrderController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = DigitalProductOrder::with(['digitalProduct', 'user'])
                ->where('status', 1)
                ->orderBy('created_at', 'DESC');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('digital_product', function ($row) {
                    return $row->digitalProduct ? $row->digitalProduct->name : '-';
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
                    $html .= '<button type="button" class="btn btn-info btn-sm detail" data-id="' . $row->id . '"><i class="bi bi-eye"></i> Detail</button>';
                    if ($row->order_status == 0) {
                        $html .= '<button type="button" class="btn btn-warning btn-sm approve" data-id="' . $row->id . '">Approve</button>';
                    }
                    $html .= '<button type="button" class="btn btn-danger btn-sm delete" data-id="' . $row->id . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['order_status', 'action'])
                ->make(true);
        }

        return view('admin.digital-product-order');
    }

    public function create() {}

    public function store(Request $request) {}

    public function show($id) {
        $digitalProductOrder = DigitalProductOrder::with(['digitalProduct', 'user'])
            ->find($id);

        if (!$digitalProductOrder) {
            return response()->json(['error' => 'Digital Product Order not found.'], 404);
        }

        return response()->json($digitalProductOrder);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {}

    public function destroy($id) {
        try {
            $digitalProductOrder = DigitalProductOrder::find($id);

            if (!$digitalProductOrder) {
                return response()->json(['success' => false, 'message' => 'Digital Product Order not found.'], 404);
            }

            $digitalProductOrder->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true, 'message' => 'Digital Product Order deleted successfully.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function approve($id) {
        try {
            $digitalProductOrder = DigitalProductOrder::find($id);

            if (!$digitalProductOrder) {
                return response()->json(['success' => false, 'message' => 'Digital Product Order not found.'], 404);
            }

            if ($digitalProductOrder->order_status == 1) {
                return response()->json(['success' => false, 'message' => 'Digital Product Order already approved.'], 400);
            }

            $digitalProductOrder->update([
                'order_status' => 1,
            ]);

            // Send email notification (uncomment if needed)
            // if ($digitalProductOrder->user && $digitalProductOrder->user->email) {
            //     Mail::to($digitalProductOrder->user->email)->send(
            //         new VerificationSuccessMail($digitalProductOrder)
            //     );
            // }

            return response()->json(['success' => true, 'message' => 'Digital Product Order approved successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}