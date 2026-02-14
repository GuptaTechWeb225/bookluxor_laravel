<?php

namespace App\Http\Controllers\Host;

use App\Http\Controllers\Controller;
use App\Models\HostHotel;
use App\Models\HotelRoom;
use App\Models\PropertyType;
use App\Models\HotelAmenity;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Enums\ViewPaths\Host\Hotel;
use App\Http\Requests\Vendor\HostHotelRequest;
use App\Http\Requests\Vendor\HotelRoomRequest;
use App\Services\HostHotelService;
use App\Services\HotelRoomService;
use Illuminate\Support\Facades\Log;
use App\Models\RoomDetail;
use App\Models\RoomBed;
use App\Models\BathroomItem;
use App\Models\GeneralAmenity;
use App\Models\FoodDrink;
use App\Models\RoomView;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;

class HostHotelController extends Controller
{


    public function __construct(
        private readonly HotelRoomService          $hotelRoomService,

    ) {}
   public function myHotel(): View
{
    $hostId = Auth::guard('host')->id();

    // Hotel fetch karte hain, agar na mile to null
    $hotel = HostHotel::with([
        'propertyType',
        'photos',
        'rooms',
        'amenities',
        'languages'
    ])->where('host_id', $hostId)->first();

    // Agar hotel exist kare to amenities/languages, warna empty array
    $amenities = $hotel ? $hotel->amenities->pluck('name')->toArray() : [];
    $languages = $hotel ? $hotel->languages->pluck('name')->toArray() : [];

    return view(Hotel::INDEX[VIEW], compact('hotel', 'amenities', 'languages'));
}



    public function updateStatus(Request $request): JsonResponse
{
    $request->validate([
        'id' => 'required|exists:host_hotels,id',
    ]);

    $hotel = HostHotel::where('id', $request->id)
        ->where('host_id', auth('host')->id())
        ->firstOrFail();

    // toggle status
    $hotel->is_active = $hotel->is_active ? 0 : 1;
    $hotel->save();

    return response()->json([
        'status' => true,
        'message' => $hotel->is_active
            ? 'Hotel activated successfully'
            : 'Hotel deactivated successfully',
        'is_active' => $hotel->is_active
    ]);
}

    /**
     * Edit form (same as add-hotel form but pre-filled)
     */
    public function editHotel(): View
    {
        $hostId = Auth::guard('host')->id();

        $hotel = HostHotel::with(['amenities', 'languages'])
            ->where('host_id', $hostId)
            ->firstOrFail();

        $propertyTypes = PropertyType::where('status', 1)->pluck('name', 'id');
        $amenitiesList = HotelAmenity::where('status', 1)->get();
        $languagesList = Language::where('status', 1)->get();

        $selectedAmenities = $hotel->amenities->pluck('id')->toArray();
        $selectedLanguages = $hotel->languages->pluck('id')->toArray();

        return view('host-view.hotel.edit-hotel', compact(
            'hotel',
            'propertyTypes',
            'amenitiesList',
            'languagesList',
            'selectedAmenities',
            'selectedLanguages'
        ));
    }

    /**
     * Update hotel (same logic as store but update)
     */
    public function updateHotel(
        HostHotelRequest $request,
        $hotelId,
        HostHotelService $service
    ) {

        Log::info('request is', ['request' => $request->all()]);
        $hotel = HostHotel::where('id', $hotelId)
            ->where('host_id', auth('host')->id())
            ->firstOrFail();

        $service->update(
            $hotel,
            $request->validated()
        );

        return response()->json([
            'status' => true,
            'message' => 'Hotel details updated successfully.',
            'redirect' => route('host.hotel.index')
        ]);
    }

    /**
     * Host ke saare rooms list
     */
    public function myRooms(): View|RedirectResponse
    {
        $hostId = Auth::guard('host')->id();

        $hotel = HostHotel::where('host_id', $hostId)->first();

        if (!$hotel) {
            return redirect()->route('host.dashboard.index')->with('warning', 'No hotel found. Add hotel first.');
        }

        $rooms = HotelRoom::where('hotel_id', $hotel->id)
            ->with(['beds', 'bathroomItems', 'generalAmenities'])
            ->latest()
            ->get();

        return view(Hotel::MY_ROOMS[VIEW], compact('hotel', 'rooms'));
    }


    // Show single room details
    public function roomShow(HotelRoom $room)
    {
        $this->authorizeRoom($room);

        $room->load(['beds', 'bathroomItems', 'generalAmenities', 'foodDrinks', 'views']);

        return view(Hotel::ROOMS_SHOW[VIEW], compact('room'));
    }

    // Create new room form
    public function roomCreate()
    {
        $hostId = auth('host')->id();
        $hotel = HostHotel::where('host_id', $hostId)->firstOrFail();

        $roomTypes        = RoomDetail::all();
        $bedTypes         = RoomBed::all();
        $bathroomItems    = BathroomItem::all();
        $generalAmenities = GeneralAmenity::all();
        $foodDrinks       = FoodDrink::all();
        $roomViews        = RoomView::all();

        return view(Hotel::ROOMS_CREATE[VIEW], compact(
            'hotel',
            'roomTypes',
            'bedTypes',
            'bathroomItems',
            'generalAmenities',
            'foodDrinks',
            'roomViews'
        ));
    }

    // Store new room
    public function roomStore(HotelRoomRequest $request)
    {
        $hostId = auth('host')->id();
        $hotel = HostHotel::where('host_id', $hostId)->first();

        if (!$hotel) {
            return response()->json([
                'status'  => false,
                'message' => 'Hotel not found. Please add hotel first.'
            ], 404);
        }

        $room = $this->hotelRoomService->store($request->validated(), $hotel->id);

        // AJAX ke liye JSON response
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'   => true,
                'message'  => 'Room added successfully!',
                'redirect' => route('host.hotel.rooms.index')
            ]);
        }

        // Normal browser submit ke liye (backup)
        return redirect()->route('host.hotel.rooms.index')
            ->with('success', 'Room added successfully!');
    }

    // Edit room form
    public function roomEdit(HotelRoom $room)
    {
        $this->authorizeRoom($room);

        $room->load(['beds', 'bathroomItems', 'generalAmenities', 'foodDrinks', 'views']);

        $hotel = $room->hotel;

        $roomTypes        = RoomDetail::all();
        $bedTypes         = RoomBed::all();
        $bathroomItems    = BathroomItem::all();
        $generalAmenities = GeneralAmenity::all();
        $foodDrinks       = FoodDrink::all();
        $roomViews        = RoomView::all();

        return view(Hotel::ROOMS_EDIT[VIEW], compact(
            'room',
            'hotel',
            'roomTypes',
            'bedTypes',
            'bathroomItems',
            'generalAmenities',
            'foodDrinks',
            'roomViews'
        ));
    }

    // Update room
    public function roomUpdate(HotelRoomRequest $request, HotelRoom $room)
    {
        $this->authorizeRoom($room);

        $this->hotelRoomService->update($request->validated(), $room);

        // Agar AJAX request hai to JSON return karo
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'   => true,
                'message'  => 'Room updated successfully!',
                'redirect' => route('host.hotel.rooms.index')
            ]);
        }

        // Normal form submit ke liye redirect
        return redirect()->route('host.hotel.rooms.index')
            ->with('success', 'Room updated successfully!');
    }
   


    public function roomDestroy(Request $request)
    {
        $roomId = $request->room_id;
        $room = HotelRoom::findOrFail($roomId);

        $this->authorizeRoom($room);

        $room->delete();

        if ($request->ajax()) {
            return response()->json([
                'status'  => true,
                'message' => 'Room deleted successfully!'
            ]);
        }

        return redirect()->route('host.hotel.rooms.index')
            ->with('success', 'Room deleted successfully!');
    }

     private function authorizeRoom(HotelRoom $room)
    {
        $hostHotelId = HostHotel::where('host_id', auth('host')->id())->value('id');

        if ($room->hotel_id !== $hostHotelId) {
            abort(403, 'You do not own this room.');
        }
    }
}
