<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourType;
use App\Models\BathroomItem;
use App\Models\FoodDrink;
use App\Models\GeneralAmenity;
use App\Models\RoomView;
use App\Models\RoomBed;
use App\Models\RoomDetail;
use App\Models\Language;
use App\Models\PropertyType;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
 
    protected $modelMap = [
        'tour-types'       => TourType::class,
        'bathroom-items'   => BathroomItem::class,
        'food-drinks'      => FoodDrink::class,
        'general-amenities' => GeneralAmenity::class,
        'room-views'       => RoomView::class,
        'room-beds'        => RoomBed::class,
        'room-details'     => RoomDetail::class,
        'languages'        => Language::class,
        'property-types'   => PropertyType::class,
    ];

    /**
     * Property settings page
     */
    public function propertySettings()
    {
        $data = [
            'tourTypes'        => TourType::all(),
            'bathroomItems'    => BathroomItem::all(),
            'foodDrinks'       => FoodDrink::all(),
            'generalAmenities' => GeneralAmenity::all(),
            'roomViews'        => RoomView::all(),
            'roomBeds'         => RoomBed::all(),
            'roomDetails'      => RoomDetail::all(),
            'languages'        => Language::all(),
            'propertyTypes'    => PropertyType::all(),
        ];

        $settingsConfig = [
            'tour-types' => [
                'title' => 'Tour Type',
                'model' => 'tour-types',
                'items' => $data['tourTypes'],
                'fields' => ['name'],
            ],
            'bathroom-items' => [
                'title' => 'Bathroom Item',
                'model' => 'bathroom-items',
                'items' => $data['bathroomItems'],
                'fields' => ['name'],
            ],
            'food-drinks' => [
                'title' => 'Food & Drink',
                'model' => 'food-drinks',
                'items' => $data['foodDrinks'],
                'fields' => ['name'],
            ],
            'general-amenities' => [
                'title' => 'General Amenity',
                'model' => 'general-amenities',
                'items' => $data['generalAmenities'],
                'fields' => ['name'],
            ],
            'room-views' => [
                'title' => 'Room View',
                'model' => 'room-views',
                'items' => $data['roomViews'],
                'fields' => ['name'],
            ],
            'room-beds' => [
                'title' => 'Room Bed',
                'model' => 'room-beds',
                'items' => $data['roomBeds'],
                'fields' => ['bed_type', 'size'],
            ],
            'room-details' => [
                'title' => 'Room Detail',
                'model' => 'room-details',
                'items' => $data['roomDetails'],
                'fields' => ['room_type'],
            ],
            'languages' => [
                'title' => 'Language',
                'model' => 'languages',
                'items' => $data['languages'],
                'fields' => ['name'],
            ],
            'property-types' => [
                'title' => 'Property Type',
                'model' => 'property-types',
                'items' => $data['propertyTypes'],
                'fields' => ['name'],
            ],
        ];

        return view('admin-views.settings.property-settings', compact('data', 'settingsConfig'));
    }

    /**
     * Store new setting
     */
    public function storeSetting(Request $request)
    {
        $modelKey = $request->model;

        if (!isset($this->modelMap[$modelKey])) {
            return response()->json(['success' => false, 'message' => 'Invalid model'], 400);
        }

        $modelClass = $this->modelMap[$modelKey];

        $fieldsMap = [
            'room-beds'    => ['bed_type' => 'required|string|max:255', 'size' => 'required|string|max:255', 'default_count' => 'nullable|integer', 'status' => 'sometimes|boolean'],
            'room-details' => ['room_type' => 'required|string|max:255', 'description' => 'nullable|string', 'max_guests' => 'nullable|integer', 'price' => 'nullable|numeric', 'status' => 'sometimes|boolean'],
            'default'      => ['name' => 'required|string|max:255', 'status' => 'sometimes|boolean'],
        ];

        $validationRules = $fieldsMap[$modelKey] ?? $fieldsMap['default'];

        $validated = $request->validate($validationRules);

        $modelClass::create($validated);

        return response()->json(['success' => true, 'message' => 'Added successfully']);
    }

    public function updateSetting(Request $request, $id)
    {
        $modelKey = $request->model;

        if (!isset($this->modelMap[$modelKey])) {
            return response()->json(['success' => false, 'message' => 'Invalid model'], 400);
        }

        $modelClass = $this->modelMap[$modelKey];
        $item = $modelClass::findOrFail($id);

        $fieldsMap = [
            'room-beds'    => ['bed_type' => 'required|string|max:255', 'size' => 'required|string|max:255', 'default_count' => 'nullable|integer', 'status' => 'sometimes|boolean'],
            'room-details' => ['room_type' => 'required|string|max:255', 'description' => 'nullable|string', 'max_guests' => 'nullable|integer', 'price' => 'nullable|numeric', 'status' => 'sometimes|boolean'],
            'default'      => ['name' => 'required|string|max:255', 'status' => 'sometimes|boolean'],
        ];

        $validationRules = $fieldsMap[$modelKey] ?? $fieldsMap['default'];
        $validated = $request->validate($validationRules);

        $item->update($validated);

        return response()->json(['success' => true, 'message' => 'Updated successfully']);
    }
    /**
     * Delete a setting
     */
    public function deleteSetting(Request $request)
    {
        $modelKey = $request->model;

        if (!isset($this->modelMap[$modelKey])) {
            return response()->json(['success' => false, 'message' => 'Invalid model'], 400);
        }

        $modelClass = $this->modelMap[$modelKey];

        $item = $modelClass::findOrFail($request->id);
        $item->delete();

        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }

    /**
     * Toggle status
     */
    public function toggleStatus(Request $request)
    {
        $modelKey = $request->model;

        if (!isset($this->modelMap[$modelKey])) {
            return response()->json(['success' => false, 'message' => 'Invalid model'], 400);
        }

        $modelClass = $this->modelMap[$modelKey];

        $item = $modelClass::findOrFail($request->id);
        $item->update(['status' => $request->status]);

        return response()->json(['success' => true, 'message' => 'Status updated']);
    }
}
