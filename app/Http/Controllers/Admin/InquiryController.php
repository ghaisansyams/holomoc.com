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
                ->addColumn('isRead', function ($row) {
                    return $row->isRead
                        ? '<span class="badge bg-success">Read</span>'
                        : '<span class="badge bg-warning">Unread</span>';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-info show" data-id="' . $row->id . '">Show</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['isRead', 'action'])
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
        $inquiry = Inquiry::find($id);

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

    public function read($id) {
        try {
            $inquiry = Inquiry::find($id);

            if (!$inquiry) {
                return response()->json(['success' => false, 'message' => 'Inquiry not found.'], 404);
            }

            $inquiry->update([
                'is_read' => 1,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }
}
