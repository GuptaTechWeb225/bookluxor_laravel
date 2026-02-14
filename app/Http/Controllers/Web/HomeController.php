<?php

namespace App\Http\Controllers\Web;

use App\Traits\CacheManagerTrait;
use App\Traits\EmailTemplateTrait;
use App\Traits\InHouseTrait;
use App\Utils\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    use InHouseTrait, EmailTemplateTrait;
    use CacheManagerTrait;

    public function __construct(
        private readonly Order        $order,
        private readonly OrderDetail  $orderDetails,
        private readonly Review       $review,
        private readonly Banner       $banner,
    )
    {
    }


    public function index(): View
    {
        $themeName = theme_root_path();
        return match ($themeName) {
            'default' => self::default_theme(),
        };
    }

    public function default_theme(): View
    {
       
        $bannerTypeMainBanner = $this->cacheBannerForTypeMainBanner();
        $bannerTypeMainSectionBanner = $this->cacheBannerTable(bannerType: 'Main Section Banner');
        $bannerTypeFooterBanner = $this->cacheBannerTable(bannerType: 'Footer Banner', dataLimit: 10);

        $userId = Auth::guard('customer')->user() ? Auth::guard('customer')->id() : 0;
        $current_date = date('Y-m-d H:i:s');

     
        return view(VIEW_FILE_NAMES['home'],
            compact(
                 'bannerTypeMainBanner', 'bannerTypeMainSectionBanner',
                'current_date',  'bannerTypeFooterBanner',  
            )
        );
    }

}
