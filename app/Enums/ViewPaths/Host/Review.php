<?php

namespace App\Enums\ViewPaths\Host;

enum Review
{
    const INDEX = [
        URI => 'index',
        VIEW => 'host-view.reviews.index'
    ];

    const UPDATE_STATUS = [
        URI => 'update-status',
        VIEW => ''
    ];

    const REVIEW_REPLY = [
        URI => 'add-review-reply',
        VIEW => ''
    ];

    const EXPORT = [
        URI => 'export',
        VIEW => ''
    ];
}
