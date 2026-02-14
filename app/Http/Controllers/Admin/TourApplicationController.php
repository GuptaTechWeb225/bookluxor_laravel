<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HostTour;
use App\Models\TourType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TourApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $tours = HostTour::query()
            ->with(['host', 'type'])
            ->where('status', 'pending')
            ->when($request->filled('tour_name'), fn($q) =>
            $q->where('name', 'like', '%' . $request->tour_name . '%'))
            ->when($request->filled('tour_type_id'), fn($q) =>
            $q->where('tour_type_id', $request->tour_type_id))
            ->when($request->filled('from_date'), fn($q) =>
            $q->whereDate('created_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) =>
            $q->whereDate('created_at', '<=', $request->to_date))
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $tourTypes = \App\Models\TourType::pluck('name', 'id');

        return view('admin-views.tour-applications.list', compact('tours', 'tourTypes'));
    }

    public function show($id): View
    {
        $tour = HostTour::with([
            'host',
            'type',
            'photos',
            'highlights',
            'slots',
            'languages'
        ])->findOrFail($id);

        return view('admin-views.tour-applications.view', compact('tour'));
    }

    public function approve($id)
    {
        $tour = HostTour::findOrFail($id);

        DB::transaction(function () use ($tour) {
            $tour->update(['status' => 'approved', 'is_active' => 1]);
            // Optional: update host status if needed
        });

        return response()->json([
            'success' => true,
            'message' => translate('Tour application approved successfully')
        ]);
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        $tour = HostTour::findOrFail($id);
        $tour->update([
            'status'    => 'rejected',
            'is_active' => 0,
            // 'rejected_reason' => $request->reason,  // ← add column if you want
        ]);

        return response()->json([
            'success' => true,
            'message' => translate('Tour application rejected')
        ]);
    }

    public function allTours(Request $request)
    {
        $tours = HostTour::query()
            ->with(['host', 'type'])
            ->when($request->filled('tour_name'), fn($q) =>
            $q->where('name', 'like', '%' . $request->tour_name . '%'))
            ->when($request->filled('tour_type_id'), fn($q) =>
            $q->where('tour_type_id', $request->tour_type_id))
            ->when($request->filled('status'), fn($q) =>
            $q->where('status', $request->status))
            ->when($request->filled('from_date'), fn($q) =>
            $q->whereDate('created_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) =>
            $q->whereDate('created_at', '<=', $request->to_date))
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $tourTypes = TourType::pluck('name', 'id');

        return view('admin-views.tours.all', compact('tours', 'tourTypes'));
    }

    public function toggleActive(Request $request)
    {
        $tour = HostTour::findOrFail($request['id']);

        $newStatus = $request->is_active ? 1 : 0;

        $tour->update([
            'is_active' => $newStatus,
            // optional: 'status' => $newStatus ? 'approved' : 'suspended'
        ]);

               return response()->json(['message' => translate('update_successfully')]);

    }
}
