<?php

namespace App\Http\Requests\Vendor;

use App\Traits\ResponseHandler;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class VendorRequest extends FormRequest
{
    use ResponseHandler;
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize():bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
  public function rules(): array
{
    $hostId = $this->id ?? auth('host')->id(); 

    return [
        'f_name' => 'required|string|max:255',
        'l_name' => 'required|string|max:255',

        'email' => 'required|email|unique:hosts,email,' . $hostId,

        'phone' => 'required|min:4|max:20|unique:hosts,phone,' . $hostId,

        'host_pan' => 'required|string|max:20|unique:hosts,host_pan,' . $hostId,

        'paypal_email' => 'nullable|email|unique:hosts,paypal_email,' . $hostId,

        'image' => 'nullable|mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff',
    ];
}


    /**
     * @return array
     */
   public function messages(): array
{
    return [
        // Basic info
        'f_name.required' => translate('first_name_is_required').'!',
        'l_name.required' => translate('last_name_is_required').'!',

        // Email
        'email.required' => translate('email_is_required').'!',
        'email.email' => translate('please_enter_a_valid_email_address').'!',
        'email.unique' => translate('this_email_is_already_registered').'!',

        // Phone
        'phone.required' => translate('phone_number_is_required').'!',
        'phone.unique' => translate('this_phone_number_is_already_registered').'!',
        'phone.max' => translate('please_ensure_your_phone_number_is_valid_and_does_not_exceed_20_characters'),
        'phone.min' => translate('phone_number_with_a_minimum_length_requirement_of_4_characters'),

        // PAN
        'host_pan.required' => translate('pan_number_is_required').'!',
        'host_pan.unique' => translate('this_pan_number_is_already_registered').'!',
        'host_pan.regex' => translate('please_enter_a_valid_pan_number').'!',

        // PayPal
        'paypal_email.email' => translate('please_enter_a_valid_paypal_email').'!',
        'paypal_email.unique' => translate('this_paypal_email_is_already_registered').'!',

        // Image
        'image.mimes' => translate('The_image_type_must_be')
            . '.jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff, .webp',
    ];
}

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new HttpResponseException(response()->json(['errors' => $this->errorProcessor($validator)]));
    }
}
