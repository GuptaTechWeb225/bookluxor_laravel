<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class   HotelRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('host')->check();
    }

     public function rules(): array
    {
        return [
            'room_name'        => 'required|string|max:255',
            'room_type_id'     => 'required|exists:room_details,id',
            'total_rooms'      => 'required|integer|min:1',
            'max_guests'       => 'required|integer|min:1',
            'room_size'        => 'nullable|numeric|min:1',
            'room_size_unit'   => 'nullable|string|max:50',
            'smoking_allowed'  => 'required|in:yes,no',
            'base_price'       => 'required|numeric|min:0',

            'beds'             => 'required|array',
            'beds.*'           => 'nullable|integer|min:0',

            'bathroom_items'   => 'nullable|array',
            'bathroom_items.*' => 'exists:bathroom_items,id',

            'general_amenities'   => 'nullable|array',
            'general_amenities.*' => 'exists:general_amenities,id',

            'food_drinks'      => 'nullable|array',
            'food_drinks.*'    => 'exists:food_drinks,id',

            'room_views'       => 'nullable|array',
            'room_views.*'     => 'exists:room_views,id',

            'discounts'        => 'nullable|array',
            'discounts.*'      => 'numeric|min:0',

            'cancelWindow'     => 'nullable|string|max:255',
            'cancelCharge'     => 'nullable|string|max:255',

            'is_nonrefund'     => 'required|boolean',
            'nonRefundDiscount'=> 'nullable|numeric|min:0',
            'nonRefundPrice'   => 'nullable|numeric|min:0',

            'is_weekly'        => 'required|boolean',
            'weeklyDiscount'   => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'room_name.required'      => 'Room name is required',
            'room_type_id.required'   => 'Please select room type',
            'total_rooms.required'    => 'Total rooms are required',
            'beds.required'           => 'Please select bed configuration',
            'base_price.required'     => 'Base price is required',
            'base_price.numeric'      => 'Base price must be a number',
        ];
    }

   
}
