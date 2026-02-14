<?php

namespace App\Enums\ViewPaths\Host;

enum Tour
{
    const INDEX = [
        URI => '/',
        VIEW => 'host-view.tour.index',
    ];
    const LIST = [
        URI => '/list',
        VIEW => 'host-view.tour.lists',
    ];

    const TOUR = [
        URI => 'create',
        VIEW => 'host-view.tour.create'
    ];
    const TOUR_VIEW = [
        URI => 'create',
        VIEW => 'host-view.tour.view'
    ];
    const TOUR_EDIT = [
        URI => 'edit',
        VIEW => 'host-view.tour.edit'
    ];
    const EARNING_STATISTICS = [
        URI => 'earning-statistics',
        VIEW => 'host-view.dashboard.partials.earning-statistics'
    ];
    const WITHDRAW_REQUEST = [
        URI => 'withdraw-request',
        VIEW => ''
    ];
    const MY_ROOMS = [
        URI => 'my-room',
        VIEW => 'host-view.hotel.my-rooms'
    ];
    const ROOMS_CREATE = [
        URI => 'room/create',
        VIEW => 'host-view.hotel.room-create'
    ];
    const ROOMS_EDIT = [
        URI => 'room/edit/',
        VIEW => 'host-view.hotel.room-edit'
    ];
    const ROOMS_SHOW = [
        URI => 'room/edit',
        VIEW => 'host-view.hotel.room-show'
    ];
    const ROOMS_STORE = [
        URI => 'room/store',
        VIEW => ''
    ];
    const ROOMS_UPDATE = [
        URI => 'room/update/',
        VIEW => ''
    ];
    const UPDATE_HOTEL = [
        URI => 'update-hotel',
        VIEW => ''
    ];
    const METHOD_LIST = [
        URI => 'method-list',
        VIEW => ''
    ];
    const ROOMS_DELETE = [
        URI => 'rooms/destroy',
        VIEW => ''
    ];

    const REAL_TIME_ACTIVITIES = [
        URI => 'real-time-activities',
        VIEW => ''
    ];
}
