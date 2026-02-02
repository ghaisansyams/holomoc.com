<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class InquiryController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Inquiry::with('product')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('product', function ($row) {
                    return $row->product ? $row->product->name : '-';
                })
                ->addColumn('verification_status', function ($row) {
                    if ($row->verification_status == 1) {
                        return '<span class="badge bg-success text-white">Read</span>';
                    } else {
                        return '<span class="badge bg-danger text-white">Unread</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-info detail" data-id="' . $row->id . '">Show</button>';
                    if ($row->verification_status == 0) {
                        $html .= '<button type="button" class="btn btn-warning verify" data-id="' . $row->id . '" data-name="' . $row->name . '">Verify</button>';
                    }
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['verification_status', 'action'])
                ->make(true);
        }

        $products = Product::where('status', 1)->orderBy('created_at', 'DESC')->get();

        return view('admin.inquiry', compact(
            'products',
        ));
    }

    public function create() {}

    public function store(Request $request) {}

    public function show($id) {
        $inquiry = Inquiry::with([
            'product.images', 
            'product.category.section'
        ])->find($id);

        if (!$inquiry) {
            return response()->json(['error' => 'Inquiry not found.'], 404);
        }

        return response()->json($inquiry);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {}

    public function destroy($id) {
        try {
            $inquiry = Inquiry::find($id);

            if (!$inquiry) {
                return response()->json(['success' => false, 'message' => 'Inquiry not found.'], 404);
            }

            $inquiry->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function verify($id) {
        try {
            $inquiry = Inquiry::find($id);

            if (!$inquiry) {
                return response()->json(['success' => false, 'message' => 'Inquiry not found.'], 404);
            }

            $inquiry->update([
                'verification_status' => 1,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }
}
