<?php

namespace App\Enums\ViewPaths\Host;

class Refund
{
    const INDEX =[
        URI => 'index',
        VIEW => 'host-view.refund.index',
    ];
    const DETAILS =[
        URI => 'details',
        VIEW => 'host-view.refund.details'
    ];
    const UPDATE_STATUS =[
        URI => 'update-status',
        VIEW => ''
    ];
    const EXPORT = [
        URI => 'export',
        VIEW => ''
    ];
}
