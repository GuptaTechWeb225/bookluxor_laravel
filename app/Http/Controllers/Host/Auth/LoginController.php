<?php

namespace App\Http\Controllers\Host\Auth;

use App\Contracts\Repositories\VendorRepositoryInterface;
use App\Enums\SessionKey;
use App\Enums\ViewPaths\Host\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Vendor\LoginRequest;
use App\Repositories\VendorWalletRepository;
use App\Services\VendorService;
use App\Traits\RecaptchaTrait;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    use RecaptchaTrait;

    public function __construct(
        private readonly VendorRepositoryInterface $vendorRepo,
        private readonly VendorService             $vendorService,
        private readonly VendorWalletRepository    $vendorWalletRepo,

    ) {
        $this->middleware('guest:host', ['except' => ['logout']]);
    }

    public function generateReCaptcha(): void
    {
        $recaptchaBuilder = $this->generateDefaultReCaptcha(4);
        if (Session::has(SessionKey::VENDOR_RECAPTCHA_KEY)) {
            Session::forget(SessionKey::VENDOR_RECAPTCHA_KEY);
        }
        Session::put(SessionKey::VENDOR_RECAPTCHA_KEY, $recaptchaBuilder->getPhrase());
        header("Cache-Control: no-cache, must-revalidate");
        header("Content-Type:image/jpeg");
        $recaptchaBuilder->output();
    }

    public function getLoginView(): View
    {
        $recaptchaBuilder = $this->generateDefaultReCaptcha(4);
        $recaptcha = getWebConfig(name: 'recaptcha');
        Session::put(SessionKey::VENDOR_RECAPTCHA_KEY, $recaptchaBuilder->getPhrase());
        return view(Auth::VENDOR_LOGIN[VIEW], compact('recaptchaBuilder', 'recaptcha'));
    }

  public function login(LoginRequest $request)
{
    $vendor = $this->vendorRepo->getFirstWhere(['identity' => $request->email]);

    if (!$vendor) {
        return response()->json([
            'status' => false,
            'message' => translate('credentials_doesnt_match')
        ], 401);
    }

    if (!Hash::check($request->password, $vendor->password)) {
        return response()->json([
            'status' => false,
            'message' => translate('credentials_doesnt_match')
        ], 401);
    }

    // if ($vendor->status !== 'approved') {
    //     return response()->json([
    //         'status' => false,
    //         'message' => translate('Not_approve_yet')
    //     ], 403);
    // }

    if ($this->vendorService->isLoginSuccessful(
        $request->email,
        $request->password,
        $request->remember
    )) {

        // if ($this->vendorWalletRepo->getFirstWhere(['id' => auth('host')->id()]) === false) {
        //     $this->vendorWalletRepo->add(
        //         $this->vendorService->getInitialWalletData(auth('host')->id())
        //     );
        // }

        if (!$vendor->is_hotel && !$vendor->is_tour) {
            return response()->json([
                'status' => true,
                'redirect' => route('host.add.index'),
                'message' => translate('please_add_any_hotel_or_tour_first')
            ]);
        }

        return response()->json([
            'status' => true,
            'redirect' => route('host.dashboard.index'),
            'message' => translate('welcome_to_your_dashboard')
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => translate('credentials_doesnt_match')
    ], 401);
}



    public function logout(): RedirectResponse
    {
        $this->vendorService->logout();
        ToastMagic::success(translate('logged_out_successfully') . '.');
        return redirect()->route('host.auth.login');
    }
}
