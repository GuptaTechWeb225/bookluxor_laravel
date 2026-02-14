<?php

namespace App\Enums\ViewPaths\Host;

enum Auth
{
    const VENDOR_LOGIN = [
        URI => 'login',
        VIEW => 'host-view.auth.login',
    ];

    const VENDOR_LOGOUT = [
        URI => 'vendor.auth.login',
        VIEW => 'host-view.auth.login'
    ];
    const RECAPTURE = [
        URI => 'recaptcha',
    ];
    const VENDOR_REGISTRATION = [
        URI => 'index',
        VIEW => 'seller_registration'
    ];


}
