 <nav class="navbar bg-white shadow-sm">
     <div class="container">

         <a class="navbar-brand" href="{{ route('home') }}">
             <img class="w-25"
                 src="{{ getStorageImages(path: $web_config['web_logo'], type: 'logo') }}"
                 alt="{{$web_config['company_name']}}">
         </a>

         <div class="d-flex align-items-center gap-3">
             <div class="topbar-text dropdown disable-autohide  __language-bar text-capitalize">
                 <a class="topbar-link btn p-1 btn-sm border-0 fw-semibold text-dark dropdown-toggle no-caret" href="#" data-toggle="dropdown">
                     @foreach($web_config['language'] as $data)
                     @if($data['code'] == getDefaultLanguage())
                     <img class="mr-1 rounded-full" width="20"
                         src="{{theme_asset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png')}}"
                         alt="{{$data['name']}}">
                     {{$data['code']}}
                     @endif
                     @endforeach
                 </a>
                 <ul class="text-align-direction dropdown-menu dropdown-menu-{{Session::get('direction') === "rtl" ? 'right' : 'left'}}">
                     @foreach($web_config['language'] as $key =>$data)
                     @if($data['status']==1)
                     <li class="change-language" data-action="{{route('change-language')}}" data-language-code="{{$data['code']}}">
                         <a class="dropdown-item pb-1" href="javascript:">
                             <img class="mr-2"
                                 width="20"
                                 src="{{theme_asset(path: 'public/assets/front-end/img/flags/'.$data['code'].'.png')}}"
                                 alt="{{$data['name']}}" />
                             <span class="text-capitalize">{{$data['name']}}</span>
                         </a>
                     </li>
                     @endif
                     @endforeach
                 </ul>
             </div>
             @if(auth('host')->check())
            <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none" data-toggle="dropdown"
                        aria-expanded="false">
                        <img src="{{ getStorageImages(path: auth('host')->user()->image_full_url, type: 'backend-profile') }}" class="rounded-circle" width="35" height="35"
                            alt="User">

                        <div class="d-none d-md-flex flex-column ms-2 lh-sm">
                            <span class="fw-semibold">                                 {{ translate('hello')}}, {{ Str::limit(auth('host')->user()->f_name, 10) }}
</span>
                            <span class="text-muted small">          {{ auth('host')->user()->email }}
</span>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow rounded-4 mt-2" style="min-width:240px;">
                        <li>
                            <a href="{{route('host.add.index')}}" class="dropdown-item">
                                <i class="bi bi-card-checklist me-2"></i> List Your Property
                            </a>
                        </li>
                        <li>
                            <a href="{{route('host.auth.logout')}}" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                            </a>
                        </li>
                    </ul>
                </div>
             
             @endif
         </div>
     </div>
 </nav>