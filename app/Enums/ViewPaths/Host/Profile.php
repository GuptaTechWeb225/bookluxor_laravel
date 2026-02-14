<?php

namespace App\Enums\ViewPaths\Host;

enum Profile
{
    const INDEX = [
        URI => 'index',
        VIEW => 'host-view.profile.index',
        ROUTE => 'vendor.profile.index'
    ];
    const UPDATE = [
        URI => 'update',
        VIEW => 'host-view.profile.update-view'
    ];
    const BANK_INFO_UPDATE = [
        URI => 'update-bank-info',
        VIEW => 'host-view.profile.bank-info-update-view'
    ];
}
