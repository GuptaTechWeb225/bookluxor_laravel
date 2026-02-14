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
use App\Enums\ViewPaths\Host\Tour;
use App\Http\Requests\Vendor\HostHotelRequest;
use App\Http\Requests\Vendor\HotelRoomRequest;
use App\Services\HostHotelService;
use App\Services\HotelRoomService;
use Illuminate\Support\Facades\Log;
use App\Models\HostTour;
use App\Models\TourType;
use App\Models\BathroomItem;
use App\Models\GeneralAmenity;
use App\Models\FoodDrink;
use App\Models\RoomView;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Http\Requests\Vendor\StoreHostTourRequest;
use App\Services\HostTourService;


class   HostTourController extends Controller
{


    public function __construct(
        private readonly HostTourService          $hostTourService,

    ) {}
    public function index(): View
    {
        $hostId = Auth::guard('host')->id();

        $tours = HostTour::where('host_id', $hostId)
        ->where('status' , 'approved')
            ->with(['type', 'host'])
            ->latest()
            ->paginate(10);

        return view(Tour::INDEX[VIEW], compact('tours'));
    }
   public function tourLists(Request $request): View
{
    $hostId = Auth::guard('host')->id();

    $tours = HostTour::where('host_id', $hostId)
        ->with(['type', 'host'])

        // 🔍 Search by name
        ->when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
        })

        // 📌 Status filter
        ->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        })

        // 📅 Created date filter
        ->when($request->created_date, function ($q) use ($request) {
            $q->whereDate('created_at', $request->created_date);
        })

        ->latest()
        ->paginate(10)
        ->withQueryString(); // pagination ke sath filter maintain

    return view(Tour::LIST[VIEW], compact('tours'));
}

    public function create(): View
    {
        $tourTypes = TourType::all();
        $languages = Language::where('status', 1)->get();

        // Pass to the view
        return view(Tour::TOUR[VIEW], compact('tourTypes', 'languages'));
    }
    public function destroy(Request $request)
    {
        $tourId = $request->tour_id;
        $tour = HostTour::findOrFail($tourId);

        // Host check (security)
        if ($tour->host_id !== auth('host')->id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $tour->delete();

        return response()->json([
            'status' => true,
            'message' => 'Tour deleted successfully!'
        ]);
    }



    public function store(StoreHostTourRequest $request)
    {
        $host = auth('host')->user();
        $data = $request->validated();

        $tour = $this->hostTourService->createTour($data, $host);

        return response()->json([
            'status' => 'success',
            'message' => 'Tour created successfully!',
            'tour_id' => $tour->id,
            'redirect' => route('host.tours.index')

        ]);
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

        return view(Tour::TOUR_VIEW[VIEW], compact('tour'));
    }


    public function edit(HostTour $tour)
    {

        $tour->load(['type', 'highlights', 'languages', 'slots', 'photos']);

        $tourTypes = TourType::all();
        $languages = Language::where('status', 1)->get();

        return view(Tour::TOUR_EDIT[VIEW],  compact('tour', 'tourTypes', 'languages'));
    }

    public function update(StoreHostTourRequest $request, HostTour $tour)
    {

        $data = $request->validated();

        $this->hostTourService->updateTour($data, $tour);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Tour updated successfully!',
                'redirect' => route('host.tours.index')
            ]);
        }

        return redirect()->route('host.tours.index')
            ->with('success', 'Tour updated successfully!');
    }

    public function updateStatus(Request $request)
{
    $tour = HostTour::where('id', $request->tour_id)
                    ->where('host_id', auth('host')->id())
                    ->firstOrFail();

    $tour->is_active = $request->has('is_active') ? 1 : 0;
    $tour->save();

    return response()->json([
        'status' => true,
        'message' => $tour->is_active ? 'Tour activated!' : 'Tour deactivated!'
    ]);
}

}
