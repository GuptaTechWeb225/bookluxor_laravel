<?php

namespace App\Enums\ViewPaths\Host;

enum Withdraw
{
    const INDEX = [
        URI => 'index',
        VIEW => 'host-view.withdraw.index',
        TABLE_VIEW => 'host-view.withdraw._table',
    ];
    const CLOSE_REQUEST = [
        URI => 'close',
        VIEW => ''
    ];
    const EXPORT = [
        URI => 'export',
        VIEW => '',
         FILE_NAME => 'Vendor-Withdraw-Request.xlsx'
    ];
}
