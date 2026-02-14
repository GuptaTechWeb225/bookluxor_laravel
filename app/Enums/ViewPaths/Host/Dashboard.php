<?php

namespace App\Enums\ViewPaths\Host;

enum Dashboard
{
    const INDEX = [
        URI => '/',
        VIEW => 'host-view.dashboard.index',
        ROUTE => 'vendor.dashboard.index'
    ];

    const ORDER_STATUS = [
        URI => 'order-status',
        VIEW => 'host-view.partials._dashboard-order-status'
    ];
    const EARNING_STATISTICS = [
        URI => 'earning-statistics',
        VIEW => 'host-view.dashboard.partials.earning-statistics'
    ];
    const WITHDRAW_REQUEST = [
            URI => 'withdraw-request',
        VIEW => ''
    ];
    const METHOD_LIST = [
        URI => 'method-list',
        VIEW => ''
    ];

    const REAL_TIME_ACTIVITIES = [
        URI => 'real-time-activities',
        VIEW => ''
    ];

}
