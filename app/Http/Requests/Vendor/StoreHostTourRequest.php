<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class StoreHostTourRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->guard('host')->check();
    }

    public function rules()
    {
        $host = auth('host')->user();

        $rules = [
            'name' => 'required|string|max:255',

            'tour_type_id' => 'required|exists:tour_types,id',
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rating' => 'required|integer|between:0,5',
            'description' => 'required|string',
            'highlight_names' => 'nullable|array',
            'highlight_names.*' => 'sometimes|string|max:255',
            'age_limit' => 'nullable|string|max:50',
            'slots' => 'required|array|min:1',
            'slots.*' => ['string', Rule::in(['morning', 'evening', 'night'])],
            'languages' => 'required|array|min:1',
            'languages.*' => 'exists:languages,id',
            'price_adult' => 'required|numeric|min:0',
            'price_child' => 'nullable|numeric|min:0',
            'free_cancellation' => 'required|in:yes,no',
            'taxes_included' => 'required|in:yes,no',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,jpg,png|max:48000',
            'delete_photos' => 'nullable|array',
        ];
        if (!$host->host_pan || !$host->paypal_email || !$host->payment_method) {
            $rules['host_pan'] = 'required|string|max:20';
            $rules['paypal_email'] = 'required|email|max:255';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Tour Name is required',
            'tour_type_id.required' => 'Tour Type is required',
            'rating.required' => 'Star rating is required',
            'description.required' => 'Description is required',
            'slots.required' => 'Please select at least one slot',
            'languages.required' => 'Select at least one language',
            'price_adult.required' => 'Adult price is required',
            'free_cancellation.required' => 'Free cancellation selection is required',
            'taxes_included.required' => 'Taxes selection is required',
            'host_pan.required' => 'PAN number is required',
            'paypal_email.required' => 'Paypal email is required',
            'photos.min' => 'Upload at least 5 photos of your tour',
            'photos.*.image' => 'Each file must be an image',
        ];
    }
}
