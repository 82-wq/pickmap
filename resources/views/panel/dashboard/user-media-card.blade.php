@can('users.index')
    <div class="col-12">
        <div class="card rounded-3 p-3 pb-0">
            <div class="row">
                <div class="col-12 col-sm-6 col-lg-6 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-id-card font-20" style="color: #D7B028;"></i>
                        <h5 class="fw-bold">{{ __("Identity information") }}</h5>
                    </div>
                    <div class="font-12 d-flex align-items-center gap-1">
                        <a href="{{ route('users.index') . '?user_identity_count=InformationPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['user_identity_count'] }}</span>
                            <span class="text-nowrap">{{ __("pending") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                        <a href="{{ route('users.index') . '?user_identity_count=DocumentsPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['user_identity_medias_count'] }}</span>
                            <span class="text-nowrap">{{ __("New certificate") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-6 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-graduation-cap font-20" style="color: #13ADB5;"></i>
                        <h5 class="fw-bold">{{ __("Educational status") }}</h5>
                    </div>
                    <div class="font-12 d-flex align-items-center gap-1">
                        <a href="{{ route('users.index') . '?educations_count=InformationPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['educations_count'] }}</span>
                            <span class="text-nowrap">{{ __("pending") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                        <a href="{{ route('users.index') . '?educations_count=DocumentsPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['educations_media_count'] }}</span>
                            <span class="text-nowrap">{{ __("New certificate") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-6 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-language font-20" style="color: #829C65;"></i>
                        <h5 class="fw-bold">{{ __("Languages status") }}</h5>
                    </div>
                    <div class="font-12 d-flex align-items-center gap-1">
                        <a href="{{ route('users.index') . '?language_certificates_count=InformationPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['language_certificates_count'] }}</span>
                            <span class="text-nowrap">{{ __("pending") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                        <a href="{{ route('users.index') . '?language_certificates_count=DocumentsPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['language_certificates_media_count'] }}</span>
                            <span class="text-nowrap">{{ __("New certificate") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-6 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-briefcase font-20" style="color: #5A7FEB;"></i>
                        <h5 class="fw-bold">{{ __("Final work experience") }}</h5>
                    </div>
                    <div class="font-12 d-flex align-items-center gap-1">
                        <a href="{{ route('users.index') . '?final_work_experiences_count=InformationPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['work_experiences_scenario_count'] }}</span>
                            <span class="text-nowrap">{{ __("pending") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                        <a href="{{ route('users.index') . '?final_work_experiences_count=DocumentsPending' }}" class="d-flex align-items-center gap-1 bg-light text-secondary rounded-pill" style="padding: 3px;">
                            <span class="bg-danger text-white rounded-pill px-1">{{ $res['work_experiences_scenario_media_count'] }}</span>
                            <span class="text-nowrap">{{ __("New certificate") }}</span>
                            <i class="fe-arrow-left pe-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endcan
