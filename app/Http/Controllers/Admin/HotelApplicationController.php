<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HostHotel;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HotelApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $hotels = HostHotel::query()
            ->with(['host', 'propertyType'])
            ->where('status', 'pending')           // only pending
            ->when($request->filled('hotel_name'), function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->hotel_name . '%');
            })
            ->when($request->filled('property_type_id'), function ($q) use ($request) {
                $q->where('property_type_id', $request->property_type_id);
            })
            ->when($request->filled('from_date'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->to_date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $propertyTypes = PropertyType::pluck('name', 'id');

        return view('admin-views.hotel-applications.list', compact(
            'hotels',
            'propertyTypes'
        ));
    }

    public function show($id): View
    {
        $hotel = HostHotel::with([
            'host',
            'propertyType',
            'photos',
            'amenities',
            'languages',
        ])->findOrFail($id);

        return view('admin-views.hotel-applications.view', compact('hotel'));
    }

    public function approve($id)
    {
        $hotel = HostHotel::findOrFail($id);

        DB::transaction(function () use ($hotel) {
            $hotel->update(['status' => 'approved', 'is_active' => 1]);
            // Optional: also update host if needed
            // $hotel->host->update(['status' => 'approved']);
        });

        return response()->json([
            'success' => true,
            'message' => 'Hotel application approved successfully'
        ]);
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        $hotel = HostHotel::findOrFail($id);
        $hotel->update([
            'status' => 'rejected',
            'is_active' => 0,
            // you can add rejected_reason column if you want
            // 'rejected_reason' => $request->reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hotel application rejected'
        ]);
    }



    public function allHotels(Request $request)
    {
        $hotels = HostHotel::query()
            ->with(['host', 'propertyType'])
            ->when($request->filled('hotel_name'), fn($q) =>
            $q->where('name', 'like', '%' . $request->hotel_name . '%'))
            ->when($request->filled('property_type_id'), fn($q) =>
            $q->where('property_type_id', $request->property_type_id))
            ->when($request->filled('status'), fn($q) =>
            $q->where('status', $request->status))
            ->when($request->filled('from_date'), fn($q) =>
            $q->whereDate('created_at', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) =>
            $q->whereDate('created_at', '<=', $request->to_date))
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends($request->query());

        $propertyTypes = PropertyType::pluck('name', 'id');

        return view('admin-views.hotels.all', compact('hotels', 'propertyTypes'));
    }





    public function toggleActive(Request $request)
    {

        $hotel = HostHotel::findOrFail($request['id']);
        $newStatus = $request->is_active ? 1 : 0;

        $hotel->update([
            'is_active' => $newStatus,
            // Optional: if you want to sync status too
            // 'status' => $newStatus ? 'approved' : 'suspended',
        ]);

        return response()->json(['message' => translate('update_successfully')]);
    }
}
