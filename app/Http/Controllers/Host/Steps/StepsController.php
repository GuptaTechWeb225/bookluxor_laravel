<?php

namespace App\Http\Controllers\Host\Steps;

use App\Enums\ViewPaths\Vendor\Order;
use App\Enums\WebConfigKey;
use App\Http\Controllers\BaseController;
use App\Traits\CustomerTrait;
use App\Traits\FileManagerTrait;
use App\Traits\PdfGenerator;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Enums\ViewPaths\Host\Steps;
use App\Models\PropertyType;
use App\Models\Language;
use App\Models\HostHotel;
use App\Models\HotelAmenity;
use App\Http\Requests\Vendor\HostHotelRequest;
use App\Http\Requests\Vendor\HotelRoomRequest;
use App\Http\Requests\Vendor\StoreHostTourRequest;
use App\Services\HostHotelService;
use App\Models\HotelRoom;
use App\Models\RoomDetail;
use App\Models\RoomBed;
use App\Models\BathroomItem;
use App\Models\GeneralAmenity;
use App\Models\FoodDrink;
use App\Models\RoomView;
use App\Models\HostTour;
use App\Models\TourType;
use Illuminate\Support\Facades\Log;
use App\Services\HotelRoomService;
use App\Services\HostTourService;
use Illuminate\Support\Facades\Storage;



class  StepsController extends BaseController
{
    use CustomerTrait;
    use PdfGenerator;
    use FileManagerTrait {
        delete as deleteFile;
        update as updateFile;
    }

    public function __construct(
        private readonly HostTourService      $tourService,

    ) {}

    /**
     * @param Request|null $request
     * @return View Index function is the starting point of a controller
     * Index function is the starting point of a controller
     */
    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View|Collection|LengthAwarePaginator|callable|RedirectResponse|null
     */
    public function index(?Request $request, string $type = null): View|Collection|LengthAwarePaginator|null|callable|RedirectResponse
    {
        return $this->getListView(request: $request);
    }
    public function getListView(object $request): View
    {
        $hostId = auth('host')->id();

        $hotel = HostHotel::with('rooms')->where('host_id', $hostId)->first();
        $rooms = $hotel ? HotelRoom::where('hotel_id', $hotel->id)->latest()->get() : collect();
        $photosCount = $hotel ? $hotel->photos()->count() : 0;

        $tours = HostTour::where('host_id', $hostId)
            ->with(['photos', 'slots', 'languages'])
            ->get();

        $tourListed = $tours->isNotEmpty();


        return view(Steps::INDEX[VIEW], compact('hotel', 'rooms', 'photosCount', 'tourListed'));
    }
    public function nextStep($id): View
    {
        $hostId = auth('host')->id();

        $hotel = HostHotel::with('rooms')
            ->where('host_id', $hostId)
            ->first();

        // Hotel ke rooms (agar hotel hai)
        $rooms = $hotel
            ? HotelRoom::where('hotel_id', $hotel->id)->latest()->get()
            : collect();

        $photosCount = $hotel ? $hotel->photos()->count() : 0;


        return view(Steps::NEXT_STEP[VIEW], compact('hotel', 'rooms', 'photosCount'));
    }

    public function addHotels(): View
    {

        $hostId = auth('host')->id();

        $hotel = HostHotel::with([
            'amenities',
            'languages'
        ])->where('host_id', $hostId)->first();
        $isEdit = $hotel ? true : false;
        $propertyTypes = PropertyType::where('status', 1)->pluck('name', 'id');
        $amenities = HotelAmenity::where('status', 1)->get();
        $languages = Language::where('status', 1)->get();
        return view(Steps::HOTEL[VIEW], compact('propertyTypes', 'amenities', 'languages', 'hotel', 'isEdit'));
    }
    public function addTour(): View
    {
        $tourTypes = TourType::all();
        $languages = Language::where('status', 1)->get();

        // Pass to the view
        return view(Steps::TOUR[VIEW], compact('tourTypes', 'languages'));
    }


    public function hotelRooms(Request $request, $roomId = null)
    {
        $hotelId = HostHotel::where('host_id', auth('host')->id())->value('id');

        $room = null;
        if ($roomId) {
            $room = HotelRoom::with([
                'beds',
                'bathroomItems',
                'generalAmenities',
                'foodDrinks',
                'views'
            ])->where('hotel_id', $hotelId)->findOrFail($roomId);
        }

        $roomTypes        = RoomDetail::all();
        $bedTypes         = RoomBed::all();
        $bathroomItems    = BathroomItem::all();
        $generalAmenities = GeneralAmenity::all();
        $foodDrinks       = FoodDrink::all();
        $roomViews        = RoomView::all();

        return view(Steps::ROOM[VIEW], compact(
            'room',
            'hotelId',
            'roomTypes',
            'bedTypes',
            'bathroomItems',
            'generalAmenities',
            'foodDrinks',
            'roomViews'
        ));
    }
    public function hotelPhotos(): View
    {
        return view(Steps::PHOTOS[VIEW]);
    }
    public function hostDetails(): View
    {
        return view(Steps::FINAL_DETAILS[VIEW]);
    }


    public function storeRooms(HotelRoomRequest $request, HotelRoomService $service)
    {
        $hostId = auth('host')->id();

        $hotel = HostHotel::where('host_id', $hostId)->first();

        if (!$hotel) {
            return response()->json([
                'status'   => false,
                'message'  => 'Hotel not found. Please add hotel first.',
                'redirect' => route('host.add.index')
            ], 404);
        }

        $room = $service->store(
            $request->validated(),
            $hotel->id
        );

        return response()->json([
            'status'   => true,
            'message'  => 'Room added successfully',
            'redirect' => route('host.add.next.step', $hotel->id),
            'data'     => [
                'room_id' => $room->id
            ]
        ]);
    }
    public function storeHotels(
        HostHotelRequest $request,
        HostHotelService $service
    ) {

        $hostId = auth('host')->id();

        $existingHotel = HostHotel::where('host_id', $hostId)->first();

        if ($existingHotel) {
            return response()->json([
                'status' => false,
                'message' => 'You already have a property. Please continue editing.',
                'redirect' => route('host.add.next.step', $existingHotel->id)
            ], 409);
        }
        $hotel = $service->create(
            $request->validated(),
            auth('host')->id()
        );

        return response()->json([
            'status' => true,
            'message' => 'Property Details submitted successfully. Please add photos.',
            'redirect' => route('host.add.next.step', $hotel->id)
        ]);
    }

    public function storePhotos(Request $request)
    {
        $request->validate([
            'photos.*' => 'required|image|max:48128',
        ]);

        $hotel = HostHotel::where('host_id', auth('host')->id())->firstOrFail();

        $order = $hotel->photos()->max('sort_order') ?? 0;

        foreach ($request->file('photos') as $file) {

            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            Storage::disk('public')->putFileAs(
                'hotel/photos',
                $file,
                $filename
            );

            // ✅ store ONLY filename in DB
            $hotel->photos()->create([
                'path'       => $filename,
                'sort_order' => ++$order,
            ]);
        }

        return response()->json([
            'status'   => true,
            'message'  => 'Photos uploaded successfully',
            'photos'   => $hotel->photos,
            'redirect' => route('host.add.next.step', $hotel->id)
        ]);
    }


    public function storeFinalDetails(Request $request)
    {
        $request->validate([
            'fnamelname' => 'required|string',
            'host_pan' => 'required|string',
            'payment_method' => 'required|string',
            'paypal_email' => 'nullable|email',
        ]);

        $hotel = HostHotel::where('host_id', auth('host')->id())->firstOrFail();
        $hotel->invoice_name_type = $request->fnamelname;
        $hotel->save();

        $host = auth('host')->user();
        $host->host_pan = $request->host_pan;
        $host->payment_method = $request->payment_method;
        $host->paypal_email = $request->paypal_email;
        $host->save();

        return response()->json([
            'message' => 'Details saved successfully!',
            'redirect' => route('host.add.next.step', $hotel->id),
        ]);
    }


    public function storeTours(StoreHostTourRequest $request)
    {
        $host = auth('host')->user();
        $data = $request->validated();

        $tour = $this->tourService->createTour($data, $host);

        return response()->json([
            'status' => 'success',
            'message' => 'Tour created successfully!',
            'tour_id' => $tour->id,
            'redirect' => route('host.add.index')

        ]);
    }

    public function updateHotels(
        HostHotelRequest $request,
        $hotelId,
        HostHotelService $service
    ) {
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
            'redirect' => route('host.add.next.step', $hotel->id)
        ]);
    }

    public function submitApprovalRequest(Request $request)
    {
        $host = auth('host')->user();
        $updateHostData = [];
        if ($request->hotel) {
            $hotel = HostHotel::where('host_id', $host->id)->first();
            if ($hotel) {
                $hotel->status = 'pending';
                $hotel->save();
            }

            $updateHostData['is_hotel'] = true;
        }

        if ($request->tour) {
            $tours = HostTour::where('host_id', $host->id)->get();
            foreach ($tours as $tour) {
                $tour->status = 'pending';
                $tour->save();
            }

            if ($tours->count()) {
                $updateHostData['is_tour'] = true;
            }
        }

        if (!empty($updateHostData)) {
            $host->update($updateHostData);
        }


        return response()->json([
            'status' => true,
            'message' => 'Request sent for approval',
            'redirect' => route('host.dashboard.index')
        ]);
    }
}
