<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function equipments(Request $request)
    {
        if ($request->wantsJson()) {
            $search = $request->get('search', '');
            $sort = $request->get('sort', 'desc');

            $paginator = Equipment::with('images')
                ->where('status', 1)
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(12);

            return response()->json([
                'equipments' => $paginator->items(),
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ]);
        }

        return view('equipments');
    }

    public function equipmentDetail($slug)
    {
        $equipment = Equipment::with('images')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('equipment-detail', compact('equipment'));
    }
}