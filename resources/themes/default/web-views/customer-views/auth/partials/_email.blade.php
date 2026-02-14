<!-- <div class="form-group">
    <label class="form-label font-semibold">
        {{ translate('email') }} / {{ translate('phone')}}
        <span class="input-required-icon">*</span>
    </label>
    <input class="form-control text-align-direction auth-email-input" type="text" name="user_identity" id="si-email"
           value="{{old('user_identity')}}" placeholder="{{ translate('enter_email_or_phone') }}"
           required>
    <div class="invalid-feedback">{{ translate('please_provide_valid_email_or_phone_number') }}</div>
</div> -->


<div class="mb-3 position-relative">
    <input type="email" class="form-control py-2 ps-5 pe-5 auth-email-input" name="user_identity" id="si-email" data-translate="email_placeholder"
        placeholder="Email address" required>
        <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ps-3 text-secondary"></i>
</div>