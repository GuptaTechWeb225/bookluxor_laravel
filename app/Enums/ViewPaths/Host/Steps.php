<?php

namespace App\Enums\ViewPaths\Host;

enum Steps
{
    const INDEX = [
        URI => 'index',
        VIEW => 'host-view.steps.index'
    ];
    const HOTEL = [
        URI => 'hotel',
        VIEW => 'host-view.steps.add-hotel'
    ];
    const NEXT_STEP = [
        URI => 'next/step',
        VIEW => 'host-view.steps.property-steps'
    ];
    const TOUR = [
        URI => 'tour',
        VIEW => 'host-view.steps.add-tour'
    ];
    const ROOM = [
        URI => 'room',
        VIEW => 'host-view.steps.add-rooms'
    ];
    const PHOTOS = [
        URI => 'photos',
        VIEW => 'host-view.steps.add-photos'
    ];
    const FINAL_DETAILS = [
        URI => 'final-details',
        VIEW => 'host-view.steps.fiinal-details'
    ];

    const UPDATE_STATUS = [
        URI => 'update-status',
        VIEW => ''
    ];
    const HOTEL_STORE = [
        URI => 'hotel-store',
        VIEW => ''
    ];
    const TOURS_STORE = [
        URI => 'tours-store',
        VIEW => ''
    ];
    const ROOMS_STORE = [
        URI => 'rooms-store',
        VIEW => ''
    ];
    const PHOTOS_STORE = [
        URI => 'photos-store',
        VIEW => ''
    ];
    const SUBMIT_APPROVE_REQ = [
        URI => 'submit-approve-request',
        VIEW => ''
    ];
    const FINAL_DETAILS_STORE = [
        URI => 'final-detail/store',
        VIEW => ''
    ];
    const HOTEL_UPDATE = [
        URI => 'hotel-update',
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
