<div class="col-lg-4">
    <div class="">
        <div class="d-flex justify-content-center">
            <div class="ext-center">
                <h3 class="mb-2 text-capitalize"> {{ translate('host_registration') }}</h3>
                <p>{{ translate('create_your_host_account').'.'.translate('already_have_account').'?'}}
                    <a class="text-primary fw-bold" href="{{route('host.auth.login')}}">{{translate('login')}}</a>
                </p>
                <div class="my-4 text-center">
                    <img width="308" src="{{ !empty($vendorRegistrationHeader?->image)  ? getStorageImages(path:imagePathProcessing(imageData: $vendorRegistrationHeader?->image, path: 'vendor-registration-setting'),type: 'product') : theme_asset('public/assets/front-end/img/media/seller-registration.png')}}" alt="" class="dark-support">
                </div>
            </div>
        </div>
    </div>
</div>
