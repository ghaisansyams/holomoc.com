<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DigitalProductOrder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;
use App\Mail\DigitalProductOrderApprovedMail;

class DigitalProductOrderController extends Controller
{
    public function index(Request $request)
    {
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
                    return 'Rp ' . number_format((int) $row->price, 0, ',', '.');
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
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->digitalProduct->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['order_status', 'price', 'action'])
                ->make(true);
        }

        return view('admin.digital-product-order');
    }

    public function show($id)
    {
        $digitalProducteOrder = DigitalProductOrder::with(['digitalProduct', 'digitalProduct.images', 'user'])->find($id);

        if (!$digitalProducteOrder) {
            return response()->json(['error' => 'Digital Product Order not found.'], 404);
        }

        return response()->json($digitalProducteOrder);
    }

    public function destroy($id)
    {
        $digitalProductOrder = DigitalProductOrder::find($id);

        if (!$digitalProductOrder) {
            return response()->json(['success' => false, 'message' => 'Digital Product Order not found.'], 404);
        }

        $digitalProductOrder->update(['status' => 0]);

        return response()->json(['success' => true, 'message' => 'Digital Product Order deleted successfully.']);
    }

    public function approve($id)
    {
        $digitalProductOrder = DigitalProductOrder::with(['digitalProduct', 'user'])->find($id);

        if (!$digitalProductOrder) {
            return response()->json(['success' => false, 'message' => 'Digital Product Order not found.'], 404);
        }

        if ($digitalProductOrder->order_status == 1) {
            return response()->json(['success' => false, 'message' => 'Digital Product Order already approved.'], 400);
        }

        $digitalProductOrder->update(['order_status' => 1]);

        // Send email notification
        if ($digitalProductOrder->user && $digitalProductOrder->user->email) {
            Mail::to($digitalProductOrder->user->email)->send(new DigitalProductOrderApprovedMail($digitalProductOrder));
        }

        return response()->json(['success' => true, 'message' => 'Digital Product Order approved successfully.']);
    }
}