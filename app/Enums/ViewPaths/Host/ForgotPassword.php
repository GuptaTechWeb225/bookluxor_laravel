<?php

namespace App\Enums\ViewPaths\Host;

enum ForgotPassword
{
    const INDEX = [
      URI => 'index',
      VIEW => 'host-view.auth.forgot-password.index'
    ];
    const OTP_VERIFICATION = [
      URI => 'otp-verification',
      VIEW => 'host-view.auth.forgot-password.verify-otp-view'
    ];
    const RESET_PASSWORD = [
        URI => 'reset-password',
        ROUTE =>'vendor.auth.reset-password',
        VIEW => 'host-view.auth.forgot-password.reset-password-view'
    ];

}
