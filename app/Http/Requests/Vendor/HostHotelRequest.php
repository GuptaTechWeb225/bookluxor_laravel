<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class HostHotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('host')->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'property_type' => 'required|exists:property_types,id',
            'rating' => 'nullable|integer|min:0|max:5',

            'address' => 'required|string',
            'description' => 'nullable|string|max:2000',
            'city' => 'required|string',
            'country' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',

            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:hotel_amenities,id',

            'languages' => 'nullable|array',
            'languages.*' => 'exists:languages,id',

            'checkin_from' => 'required',
            'checkin_until' => 'required',
            'checkout_from' => 'required',
            'checkout_until' => 'required',

            'children' => 'required|boolean',
            'pets' => 'required|string',
            'removed_photo_ids' => 'nullable|string', // Add this line
            'photos.*' => 'nullable|image|max:48128',


        ];
    }

    public function messages(): array
    {
        return [

            // Hotel basic info
            'name.required' => 'Please enter the hotel name.',
            'name.string' => 'Hotel name must be a valid text.',
            'name.max' => 'Hotel name cannot exceed 255 characters.',

            'property_type.required' => 'Please select a property type.',
            'property_type.exists' => 'Selected property type is invalid.',

            'rating.integer' => 'Hotel rating must be a number.',
            'rating.min' => 'Hotel rating cannot be less than 0.',
            'rating.max' => 'Hotel rating cannot be more than 5 stars.',

            // Location
            'address.required' => 'Please enter the hotel address.',
            'city.required' => 'Please enter the city name.',
            'country.required' => 'Please enter the country name.',

            'latitude.required' => 'Hotel location latitude is required.',
            'latitude.numeric' => 'Latitude must be a valid number.',

            'longitude.required' => 'Hotel location longitude is required.',
            'longitude.numeric' => 'Longitude must be a valid number.',

            // Amenities
            'amenities.array' => 'Amenities selection format is invalid.',
            'amenities.*.exists' => 'One or more selected amenities are invalid.',

            // Languages
            'languages.array' => 'Languages selection format is invalid.',
            'languages.*.exists' => 'Please select valid languages.',

            // Check-in / Check-out
            'checkin_from.required' => 'Please select check-in start time.',
            'checkin_until.required' => 'Please select check-in end time.',

            'checkout_from.required' => 'Please select check-out start time.',
            'checkout_until.required' => 'Please select check-out end time.',

            // Policies
            'children.required' => 'Please specify if children are allowed.',
            'children.boolean' => 'Children field must be yes or no.',

            'pets.required' => 'Please specify pet policy.',
            'pets.string' => 'Pet policy value is invalid.',
        ];
    }
}
