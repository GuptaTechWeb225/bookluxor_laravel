


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ session()->get('direction') ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="_token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $web_config['fav_icon']['path'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $web_config['fav_icon']['path'] }}">
        <title>{{ translate('hotel_Rooms')}}</title>
    <link rel="shortcut icon" href="{{getStorageImages(path: getWebConfig(name: 'company_fav_icon'), type:'backend-logo')}}">
   <style>
        :root {
            --base: {{ $web_config['primary_color'] }};
            --bs-base-rgb: {{ getHexToRGBColorCode($web_config['primary_color']) }};
            --base-2: {{ $web_config['secondary_color'] }};
            --web-primary: {{ $web_config['primary_color'] }};
            --web-primary-10: {{ $web_config['primary_color'] }}10;
            --web-primary-20: {{ $web_config['primary_color'] }}20;
            --web-primary-40: {{ $web_config['primary_color'] }}40;
            --web-secondary: {{ $web_config['secondary_color'] }};
            --web-direction: {{ Session::get('direction') }};
            --text-align-direction: {{ Session::get('direction') === "rtl" ? 'right' : 'left' }};
            --text-align-direction-alt: {{ Session::get('direction') === "rtl" ? 'left' : 'right'}};
        }

        .dropdown-menu:not(.m-0) {
            margin-{{ Session::get('direction') === "rtl" ? 'right' : 'left' }}: -8px !important;
        }

        @media (max-width: 767px) {
            .navbar-expand-md .dropdown-menu > .dropdown > .dropdown-toggle {
                padding-{{ Session::get('direction') === "rtl" ? 'left' : 'right'}}: 1.95rem;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/main.css') }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/bootstrap-icons.min.css') }}">
    
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/back-end/css/toastr.css') }}"/>



    {!! ToastMagic::styles() !!}
</head>

<div class="container py-5">
    <div class="d-flex align-items-center justify-content-center py-2">
        <img src="/assets/images/hero/logo.png" alt="">
    </div>
    <h4 class="text-center my-3">What does your hotel look like?</h4>
    <div class="row  d-flex align-items-center justify-content-center">
        <div class="col-12 col-lg-6">
            <form id="roomForm"
                method="POST"
                action="{{ route('host.add.photos.store') }}">
                @csrf

                <div class="card p-4">
                    <p class=" mb-2">
                        <span class="fw-semibold">Upload at least 5 photos of your property</span> The more you upload,
                        the more likely you are to get bookings.
                    </p>
                    <p class="text-muted small mb-3">

                    </p>
                        <div class="border border-2 border-dashed rounded-3 p-4 text-center mb-4" id="uploadBox">
                            <p class="fw-semibold mb-2">
                                Drag And Drop
                            </p>


                            <button type="button" class="btn btn-outline-primary px-4 rounded-3" onclick="fileInput.click()">
                                <i class="bi bi-camera"></i> Upload photos
                            </button>

                            <input type="file" id="fileInput" multiple accept="image/*" hidden>

                            <div class="text-muted small mt-2">
                                jpg / jpeg / png, max 47MB each
                            </div>
                        </div>

                        <p class="text-muted small mb-3">
                            Choose a main photo that makes a good first impression.
                            Drag photos to change their order.
                        </p>

                        <div class="row g-3" id="previewContainer"></div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <small class="text-danger" id="errorText"></small>

                        <button type="submit" class="btn btn-primary text-end px-4" id="savePhotos">
                            Save
                        </button>

                    </div>
            </form>

        </div>
    </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/vendor/jquery/dist/jquery-2.2.4.min.js') }}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ theme_asset(path: "public/assets/back-end/js/toastr.js") }}"></script>
<script src="{{ theme_asset(path: 'public/assets/select2/js/select2.js') }}"></script>
<script src="{{ theme_asset(path: 'public/assets/select2/js/select-custom.js') }}"></script>
<script src="{{ theme_asset(path: 'public/assets/front-end/js/custom.js') }}"></script>
{!! ToastMagic::scripts() !!}

<script>
    // Files array already defined
    let files = [];

    // File input change
    $('#fileInput').on('change', function(e) {
        [...e.target.files].forEach(file => {
            files.push(file);
            preview(file);
        });
    });

    // Preview function
    function preview(file) {
        let reader = new FileReader();
        reader.onload = e => {
            $('#previewContainer').append(`
            <div class="col-4" data-name="${file.name}">
                <div class="position-relative">
                    <img src="${e.target.result}" class="img-fluid rounded-3">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0"
                        onclick="removePreview('${file.name}')">
                        ✕
                    </button>
                </div>
            </div>
        `);
        };
        reader.readAsDataURL(file);
    }

    // Remove preview
    function removePreview(name) {
        files = files.filter(f => f.name !== name);
        $(`[data-name="${name}"]`).remove();
    }

    // AJAX Submit on Save
    $('#roomForm').on('submit', function(e) {
        e.preventDefault();



        $('#errorText').text('');

        let formData = new FormData(this);
        files.forEach(f => formData.append('photos[]', f));

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name=_token]').attr('content')
            },
            beforeSend() {
                $('#savePhotos').prop('disabled', true).text('Uploading...');
            },
            success(res) {
                if (res.status) {
                    toastr.success(res.message);

                    // Optional: Clear files & preview
                    files = [];
                    $('#previewContainer').empty();

                    setTimeout(() => {
                        window.location.href = res.redirect;
                    }, 1200);
                } else {
                    toastr.error(res.message || 'Upload failed');
                }
            },
            error(xhr) {
                let msg = xhr.responseJSON?.message || 'Something went wrong';
                toastr.error(msg);
            },
            complete() {
                $('#savePhotos').prop('disabled', false).text('Save');
            }
        });
    });
</script>

</body>

</html>