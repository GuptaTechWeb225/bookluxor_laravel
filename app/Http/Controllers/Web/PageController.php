<?php

namespace App\Http\Controllers\Web;

use App\Contracts\Repositories\BusinessPageRepositoryInterface;
use App\Contracts\Repositories\BusinessSettingRepositoryInterface;
use App\Contracts\Repositories\HelpTopicRepositoryInterface;
use App\Contracts\Repositories\RobotsMetaContentRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\HelpTopicCategory;

class PageController extends Controller
{
    public function __construct(
        private readonly BusinessSettingRepositoryInterface   $businessSettingRepo,
        private readonly HelpTopicRepositoryInterface         $helpTopicRepo,
        private readonly RobotsMetaContentRepositoryInterface $robotsMetaContentRepo,
        private readonly BusinessPageRepositoryInterface      $businessPageRepo,
    )
    {
    }

    public function getPageView(Request $request): View|RedirectResponse
    {
        $filter = ['slug' => $request['slug']];
        if (!($request->has('source') && $request->source == 'admin')) {
            $filter += ['status' => 1];
        }
        $businessPage = $this->businessPageRepo->getFirstWhere(params: $filter, relations: ['banner']);
        if (!$businessPage) {
            Toastr::error(translate('Page_not_found'));
            return redirect()->route('home');
        }
        $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(params: ['page_name' => $request['slug']]);
        if (!$robotsMetaContentData) {
            $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(params: ['page_name' => 'default']);
        }
        return view(VIEW_FILE_NAMES['business_page'], compact('businessPage', 'robotsMetaContentData'));
    }

    public function getContactView(): View
    {
        $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(params: ['page_name' => 'contacts']);
        if (!$robotsMetaContentData) {
            $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(params: ['page_name' => 'default']);
        }
        $recaptcha = getWebConfig(name: 'recaptcha');
        return view(VIEW_FILE_NAMES['contacts'], compact('recaptcha', 'robotsMetaContentData'));
    }

   public function getHelpTopicView(): View
{
    $robotsMetaContentData = $this->robotsMetaContentRepo->getFirstWhere(['page_name' => 'helpTopic'])
        ?? $this->robotsMetaContentRepo->getFirstWhere(['page_name' => 'default']);

    $categories = HelpTopicCategory::where('status', 1)
        ->with(['faqs' => function ($q) {
            $q->where('status', 1)->where('type', 'default')->orderBy('id', 'desc');
        }])
        ->get();

    $pageTitleBanner = $this->businessSettingRepo
        ->whereJsonContains(['type' => 'banner_faq_page'], ['status' => '1']);

    return view(VIEW_FILE_NAMES['faq'], compact(
        'categories',
        'pageTitleBanner',
        'robotsMetaContentData'
    ));
}


}
