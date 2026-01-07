@if(request()->has('visa_id'))

    <div class="card ">
        <div class="card-body">
            <div class="row mb-2">
                <div class="col-12 col-lg-6 mb-2">
                    <p class="mb-1">{{ __("Visa") }}</p>
                    <div class="d-flex align-items-center">
                        <span>
                            <svg width="25" height="25" viewBox="0 0 16 16" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.7127 4.95882C14.182 5.46777 13.7159 6.16634 13.0236 6.16634H2.33203C1.77975 6.16634 1.33203 5.71863 1.33203 5.16634V4.27967C1.33203 2.65301 2.65203 1.33301 4.2787 1.33301H5.82536C6.91203 1.33301 7.25203 1.68634 7.68536 2.26634L8.6187 3.50634C8.82537 3.77967 8.85203 3.81301 9.2387 3.81301H11.0987C12.1317 3.81301 13.0627 4.25397 13.7127 4.95882Z"
                                    fill="#F57F17" fill-opacity="0.5"/>
                                <path
                                    d="M13.6554 7.16603C14.2064 7.16602 14.6535 7.61168 14.6554 8.16264L14.6654 11.0995C14.6654 13.0662 13.0654 14.6662 11.0987 14.6662H4.8987C2.93203 14.6662 1.33203 13.0662 1.33203 11.0995V8.16618C1.33203 7.6139 1.77974 7.16619 2.33202 7.16618L13.6554 7.16603Z"
                                    fill="#F57F17"/>
                            </svg>
                        </span>
                        <span
                            class="text-dark font-18">{{ !empty($apply->visa) ? $apply->visa->full_name : '---' }}</span>
                    </div>
                </div>
                <div class="col-12 col-lg-6 mb-2">
                    <p class="mb-1">{{ __("Contract package") }}</p>
                    <div class="d-flex align-items-center">
                        <span>
                            <svg width="25" height="25" viewBox="0 0 16 17" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.4735 5.71329L8.34014 8.68663C8.13348 8.80663 7.87348 8.80663 7.66014 8.68663L2.52681 5.71329C2.16014 5.49996 2.06681 4.99996 2.34681 4.68663C2.54014 4.46663 2.76014 4.28663 2.99348 4.15996L6.60681 2.15996C7.38014 1.72663 8.63348 1.72663 9.40681 2.15996L13.0201 4.15996C13.2535 4.28663 13.4735 4.47329 13.6668 4.68663C13.9335 4.99996 13.8401 5.49996 13.4735 5.71329Z"
                                    fill="#F57F17" fill-opacity="0.5"/>
                                <path
                                    d="M7.62161 9.92626V14.4729C7.62161 14.9796 7.10828 15.3129 6.65495 15.0929C5.28161 14.4196 2.96828 13.1596 2.96828 13.1596C2.15495 12.6996 1.48828 11.5396 1.48828 10.5863V7.14626C1.48828 6.61959 2.04161 6.28626 2.49495 6.54626L7.28828 9.32626C7.48828 9.45293 7.62161 9.67959 7.62161 9.92626Z"
                                    fill="#F57F17"/>
                                <path
                                    d="M8.37891 9.92626V14.4729C8.37891 14.9796 8.89224 15.3129 9.34557 15.0929C10.7189 14.4196 13.0322 13.1596 13.0322 13.1596C13.8456 12.6996 14.5122 11.5396 14.5122 10.5863V7.14626C14.5122 6.61959 13.9589 6.28626 13.5056 6.54626L8.71224 9.32626C8.51224 9.45293 8.37891 9.67959 8.37891 9.92626Z"
                                    fill="#F57F17"/>
                            </svg>
                        </span>
                        <span
                            class="text-dark font-18">{{ !empty($apply->package) ? $apply->package->en_name : '---' }}</span>
                    </div>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-12 col-lg-6 px-1 mb-2">
                    <div class=" p-2 rounded-3 h-100 d-grid align-content-between
                    @if($apply->status == 'refused' || $apply->status == "rescinded")
                           bg-soft-danger
                    @elseif($apply->status == 'in_progress')
                           bg-soft-primary
                    @elseif($apply->status == 'granted')
                           bg-soft-success
                    @elseif($apply->status == 'pend')
                           bg-soft-warning
                    @else bg-light @endif" id="updateApplyStatusSection">
                        <div class="d-flex justify-content-between">
                            <p class="font-weight-bold mb-2 text-dark font-16">{{ __("Executive status") }}</p>
                            <div class="btn-group">
                                <button type="button" style="height: 25px"
                                        class="btn btn-sm dropdown-toggle dropdown-toggle-split"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu " data-popper-placement="top-start">
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::Status_In_progress }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::Status_In_progress) }}
                                    </a>
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::Status_Granted }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::Status_Granted) }}
                                    </a>
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::Status_Refused }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::Status_Refused) }}
                                    </a>
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::Status_Pend }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::Status_Pend) }}
                                    </a>
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::Status_Rescinded }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::Status_Rescinded) }}
                                    </a>
                                </div>
                            </div>

                        </div>
                        <div class="px-2">
                            <div
                                class="m-0 font-16 font-weight-bold text-left
                                @if($apply->status == 'refused' || $apply->status == "rescinded")
                                       text-danger
                                @elseif($apply->status == 'in_progress')
                                       text-primary
                                @elseif($apply->status == 'granted')
                                       text-success
                                @elseif($apply->status == 'pend')
                                       text-warning
                                @else text-secondary @endif"
                                id="apply_status" dir="ltr">
                                <span id="apply_status_icon">
                                    <i class="fe-clock"></i>
                                </span>
                                <span id="apply_status_text" class="text-capitalize">
                                    {{ str_replace('_',' ',$apply->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6 px-1 mb-2">

                    <div class=" p-2 rounded-3 h-100 d-grid align-content-between
                    @if($apply->contract_status == 'close' || $apply->contract_status == "terminated")
                           bg-soft-danger
                    @elseif($apply->contract_status == 'open')
                           bg-soft-success
                    @endif" id="updateApplyContractStatusSection">
                        <div class="d-flex justify-content-between">
                            <p class="font-weight-bold mb-2 text-dark font-16">{{ __("Contract status") }}</p>
                            <div class="btn-group">
                                <button type="button" style="height: 25px"
                                        class="btn btn-sm dropdown-toggle dropdown-toggle-split"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="mdi mdi-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu " data-popper-placement="top-start">
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyContractStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::contract_status_open }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::contract_status_open) }}
                                    </a>
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyContractStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::contract_status_close }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::contract_status_close) }}
                                    </a>
                                    <a class="dropdown-item text-capitalize"
                                       onclick="updateApplyContractStatus({{$apply->id}},'{{ \App\Constants\ApplyConstant::contract_status_terminated }}');"
                                       href="javascript:void(0)">
                                        {{ str_replace('_',' ',\App\Constants\ApplyConstant::contract_status_terminated) }}
                                    </a>
                                </div>
                            </div>

                        </div>
                        <div class="px-2">
                            <div
                                class="m-0 font-16 font-weight-bold text-left
                                @if($apply->contract_status == 'close' || $apply->contract_status == "terminated")
                                       text-danger
                                @elseif($apply->contract_status == 'open')
                                       text-success
                               @endif"
                                id="apply_contract_status" dir="ltr">
                                <span id="apply_contract_status_icon">
                                    <i class="fe-clock"></i>
                                </span>
                                <span id="apply_contract_status_text" class="text-capitalize">
                                    {{ str_replace('_',' ',$apply->contract_status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row mb-2">
                @php
                    $address = \App\Models\Address::query()
                    ->where(['user_id'=>$apply->user_id,'is_until_now'=>1])
                    ->with(['country','state','city'])->orderBy('to_date','DESC')->first();
                @endphp
                @if(isset($address) && $address)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">
                            {{ __("Country") }}
                        </span>
                        <span class="text-capitalize text-dark">
                            {{ !empty($address->country) ? $address->country->name : '---' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center  mb-2">
                        <span class="text-muted">
                            {{ __("State/Ostan") }}
                        </span>
                        <span class="text-capitalize text-dark">
                            {{ !empty($address->state) ? $address->state->name : '---' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center  mb-2">
                        <span class="text-muted">
                            {{ __("City") }}
                        </span>
                        <span class="text-capitalize text-dark">
                            {{ !empty($address->city) ? $address->city->name : '---' }}
                        </span>
                    </div>
                @endif
                <div class="d-flex justify-content-between align-items-center">
                    <span>
                        {{ __("Residence status") }}
                    </span>
                    @if(isset($apply) && $apply->user->residence_status == 'offshore')
                        <span class=" badge bg-light text-secondary rounded-3  py-1 px-2">{{ __("offshore") }}</span>
                    @elseif(isset($apply) &&  $apply->user->residence_status == 'onshore')
                        <span class=" badge badge-soft-primary rounded-3  py-1 px-2">{{ __("onshore") }}</span>
                    @endif
                </div>
            </div>


            @if($apply->visa_id == 2)
                <div class="bg-light rounded-3 p-2 mb-2">
                    <div class="d-flex align-items-center justify-content-between mx-1">
                        <small class="flex-fill text-muted my-1">{{ __("Start of the first year of business") }}</small>
                        <b class="text-dark my-1">{{ !empty($StartingDateOfBusiness->show_date) ? $StartingDateOfBusiness->show_date : __("---") }}</b>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mx-1">
                        <small
                            class="flex-fill text-muted my-1">{{ __("Start of the second year of business") }}</small>
                        <b class="text-dark my-1">{{ !empty($StartingDateOfSecondYearOfBusiness->show_date) ? $StartingDateOfSecondYearOfBusiness->show_date : __("---") }}</b>
                    </div>
                </div>
            @endif


            <hr>
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">
                            {{ __("passport expiration date") }}
                        </span>
                    <span class="text-capitalize text-dark">
                            {{ !empty($apply->user) && !empty($apply->user->passport_expired_at)
                                        ? \Illuminate\Support\Carbon::parse($apply->user->passport_expired_at)->format('Y/m/d') : '---' }}
                        </span>
                </div>
                @if($apply->contract_renewal_end_date)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">
                            {{ __("تاریخ پایان تمدید قرارداد") }}
                        </span>
                        <span class="text-capitalize text-dark">
                            {{ !empty($apply->contract_renewal_end_date) && !empty($apply->contract_renewal_end_date)
                                        ? \Illuminate\Support\Carbon::parse($apply->contract_renewal_end_date)->format('Y/m/d') : '---' }}
                        </span>
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">
                            {{ __("Contract end date") }}
                        </span>
                        <span class="text-capitalize text-dark">
                            {{ !empty($apply->contract_end_date) && !empty($apply->contract_end_date)
                                        ? \Illuminate\Support\Carbon::parse($apply->contract_end_date)->format('Y/m/d') : '---' }}
                        </span>
                    </div>
                @endif

                @if($apply && $apply->visa_id == 6)

                    <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">
                                {{ __("Assessment comment date") }}
                            </span>
                        @php
                            $lastAssessment = \App\Models\ApplyAssessment::query()->where(['apply_id' => $apply->id])->orderBy('created_at','DESC')->first();
                        @endphp
                        @if(isset($lastAssessment) && !empty($lastAssessment))
                            <span class="text-capitalize text-dark">
                            {{ !empty($lastAssessment->appraiser_organization_comment_date)
                                        ? \Illuminate\Support\Carbon::parse($lastAssessment->appraiser_organization_comment_date)->format('Y/m/d') : '---' }}
                            </span>
                        @else
                            <span class="text-capitalize text-dark">---</span>
                        @endif
                    </div>



                    <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">
                                {{ __("Invitation comment date") }}
                            </span>
                        @php
                            $lastInvitation = \App\Models\Invitation::query()->where(['apply_id' => $apply->id])->orderBy('created_at','DESC')->first();
                        @endphp
                        @if(isset($lastInvitation) && !empty($lastInvitation))
                            <span class="text-capitalize text-dark">
                            {{ !empty($lastInvitation->appraiser_organization_comment_date)
                                        ? \Illuminate\Support\Carbon::parse($lastInvitation->appraiser_organization_comment_date)->format('Y/m/d') : '---' }}
                            </span>
                        @else
                            <span class="text-capitalize text-dark">---</span>
                        @endif
                    </div>

                @endif

                @if($apply && $apply->visa_id == 1)
                    @php
                        $businessInformation = \App\Models\BusinessInformation::query()
                        ->where(['apply_id' => $apply->id])
                        ->orderBy('created_at','DESC')
                        ->with(['businessStartOperating'])
                        ->first();
                    @endphp
                    @if(isset($businessInformation) && !empty($businessInformation->businessStartOperating))
                        <div class="d-flex justify-content-between align-items-top mb-2">
                            <span class="text-muted">
                                {{ __("Starting the first year of business date") }}
                            </span>
                            <span class="text-capitalize text-dark">
                                @foreach($businessInformation->businessStartOperating as $startFirst)
                                    @if(!empty($startFirst->starting_the_first_year_of_business_date))
                                        <span class="d-block">
                                            {{ \Illuminate\Support\Carbon::parse($startFirst->starting_the_first_year_of_business_date)->format('Y/m/d') }}
                                        </span>
                                    @endif
                                @endforeach
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-top mb-2">
                            <span class="text-muted">
                                {{ __("Starting the second year of business date") }}
                            </span>
                            <span class="text-capitalize text-dark">
                                 @foreach($businessInformation->businessStartOperating as $startSecond)
                                    @if(!empty($startSecond->starting_the_second_year_of_business_date))
                                        <span class="d-block">
                                            {{ \Illuminate\Support\Carbon::parse($startSecond->starting_the_second_year_of_business_date)->format('Y/m/d') }}
                                       </span>
                                    @endif
                                @endforeach
                            </span>
                        </div>
                    @endif
                @endif
            </div>
            <div class="row mb-2">
                <div class="col-12">
                    <button
                        class="btn w-100 btn-soft-primary border-0 font-14 p-2 waves-effect waves-light position-relative"
                        type="button"
                        id="sidebar_apply_operator_btn"
                        data-bs-toggle="modal"
                        data-bs-target="#applyOperatorChangeModal">
                    <span class="position-absolute text-muted" style="right: 10px">
                        {{ __("Apply operator") }}:
                    </span>
                        <span id="sidebar_apply_operator_name">
                        {{ !empty($apply->operator->full_name) ? $apply->operator->full_name : __("Unknown") }}
                    </span>
                        <i class="fas fa-external-link-alt position-absolute " style="left: 10px"></i>

                    </button>
                </div>
            </div>

            <div class="row px-2 position-relative"
                 data-client_name="{{ !empty($apply->user->full_name) ? $apply->user->full_name : ''  }}"
                 data-visa_name="{{ $apply->visa->full_name?:"" }}"
                 data-visa_id="{{ $apply->visa->id?:0 }}"
                 data-apply_id="{{ $apply->id?:0 }}"
                 data-bs-toggle="modal"
                 data-bs-target="#applyLabelModal"
                 data-id="0"
                 id="apply_label_badge"></div>

        </div>
    </div>


    <div class="card d-xs-none">
        <div class="card-body">
            <ul class="ub-sidebar-menu apply-menu mb-0"
                id="myTab">

                @can('filenotes.show')
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'filenote' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=filenote&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-edit-1  me-2"></i>
                            {{ __("File Note") }}
                        </a>
                    </li>
                @endcan

                @can('action_plan.show')
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'action-plan' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=action-plan&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fab fa-trello noti-icon"></i>
                            {{ __("Action Plans") }}
                        </a>
                    </li>
                @endcan

                @can('tickets.index')
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'ticket' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=ticket&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="far fa-comment me-2"></i>
                            {{ __("Tickets") }}
                        </a>
                    </li>
                @endcan
                @can('applies.show')
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'apply' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=apply&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-info me-2"></i>
                            {{ __("File Information") }}
                        </a>
                    </li>
                @endcan
                @can('applies.show')
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'contract-information' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=contract-information&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-info me-2"></i>
                            {{ __("Contract information") }}
                        </a>
                    </li>
                @endcan
                @if($apply->visa_id == 1)
                    <li class="">
                        <a class="text-decoration-none  d-flex {{ request()->get('section') == 'business-information' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=business-information&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-info me-2"></i>
                            {{ __("Business information") }}
                        </a>
                    </li>
                @endif
                {{--                    @can('applies.show')--}}
                {{--                        <li>--}}
                {{--                            <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyFamily' ? 'active' : 'text-muted' }}"--}}
                {{--                               href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=applyFamily&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">--}}
                {{--                                <i class="fe-users me-2"></i>--}}
                {{--                                {{ __("companions") }}--}}
                {{--                            </a>--}}
                {{--                        </li>--}}
                {{--                    @endcan--}}

                @can('userstructure.show')
                    <li class="">
                        <a class="text-decoration-none d-flex justify-content-between {{ request()->get('section') == 'group' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=group&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <span>
                                <i class="fe-check-square me-2"></i>
                            {{ __("File steps") }}
                            </span>
                        </a>
                    </li>
                @endcan
                @if( in_array($apply->visa_id,[8,12]) )
                    @can('admission.show')
                        <li class="">
                            <a class="text-decoration-none d-flex {{ request()->get('section') == 'admission' ? 'active' : 'text-muted' }}"
                               href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=admission&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                                <i class="fe-phone-call me-2"></i>
                                {{ __("Educational apply") }}
                            </a>
                        </li>
                    @endcan
                @endif

                @can('applylineups.show')
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyLineup' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=applyLineup&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{$apply->id}}">
                            <i class="fe-calendar me-2"></i>
                            {{ __("Important Date") }}
                        </a>
                    </li>
                @endcan

                @can('medias.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyMedia' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=applyMedia&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-folder me-2"></i>
                            {{ __('Document list') }}
                        </a>
                    </li>
                @endcan

                    @if(in_array($apply->visa_id,[16,18,19]))
                        <li>
                            <a class="text-decoration-none d-flex {{ request()->get('section') == 'sponsorinfo' ? 'active' : 'text-muted' }}"
                               href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=sponsorinfo&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                                <i class="fe-edit-1  me-2"></i>
                                اطلاعات کارفرما
                            </a>
                        </li>
                    @endif

                    @can('final-work-experience-report.index')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyMedia' ? 'active' : 'text-muted' }}"
                       href="{{ url('/users-v2/'.$apply->user_id.'/edit?section=finalWorkExperience&user_id='.$apply->user_id) }}">
                        <i class="fe-briefcase me-2"></i>
                        {{ __("Final employment history") }}
                    </a>
                </li>
                    @endcan

                @can('survey.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'survey' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=survey&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fab fa-wpforms me-2"></i>
                            {{ __('Survey') }}
                        </a>
                    </li>
                @endcan

                {{--       JUST FOR SKILL VISA
                    @if(in_array('picktalk',auth()->roles->toArray()))
                        @endif--}}
                @if(in_array($apply->visa_id,[9,6,11,17,22,27]))
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'apply-assessment' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=apply-assessment&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-edit-1  me-2"></i>
                            {{ __("Assessment") }}
                        </a>
                    </li>
                @endif
                @if(in_array($apply->visa_id,[9,6,11,17,22]))
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'eoi' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=eoi&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-edit-1  me-2"></i>
                            {{ __("EOI") }}
                        </a>
                    </li>
                @endif
                @if(in_array($apply->visa_id,[9,6,11,17,22,27]))
                    <li>
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'invitation-V2' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=invitation-V2&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-edit-1  me-2"></i>
                            {{ __("Invitation") }}
                        </a>
                    </li>
                @endif

                @can('installments.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'installment' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=installment&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-dollar-sign me-2"></i>
                            {{ __("Installment") }}
                        </a>
                    </li>
                @endcan
                @can('applies.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'visa' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=visa&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fa fa-passport me-2"></i>
                            {{ __("Visa") }}
                        </a>
                    </li>
                @endcan
                @can('notes.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'note' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=note&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-edit-1 me-2"></i>
                            {{ __("Admin note") }}
                        </a>
                    </li>
                @endcan


                @can('introductions.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'introduction' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=introduction&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-share-2 me-2"></i>
                            {{ __("Introduction") }}
                        </a>
                    </li>
                @endcan
                @can('critics_and_suggestions.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'criticsAndSuggestions' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=criticsAndSuggestions&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-share-2 me-2"></i>
                            {{ __("Critics and suggestions") }}
                        </a>
                    </li>
                @endcan
                @can('evaluatorfee.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'evaluatorfee' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=evaluatorfee&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-dollar-sign me-2"></i>
                            {{ __("Evaluator fee") }}
                        </a>
                    </li>
                @endcan
                @can('bells.show')
                    <li class="">
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'bell' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=bell&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-bell me-2"></i>
                            {{ __("Alerts") }}
                        </a>
                    </li>
                @endcan
                @can('calls.show')
                    <li class="">
                        <a class="text-decoration-none  d-flex {{ request()->get('section') == 'call' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=call&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-phone-call me-2"></i>
                            {{ __("Monthly Calls") }}
                        </a>
                    </li>
                @endcan




            </ul>
        </div>
    </div>


    @include('panel.apply.part.applyOperatorChangeModal')
    @include('panel.apply.part.applyLabelModal')
    @push('js')
        <script>
            @can('trello.index')
            showTrelloModel();
            @endcan

            function showTrelloModel(parent_id = 0) {
                $.ajax({
                    url: '{{ route('trello.index') }}',
                    type: 'get',
                    data: 'apply_id={{ request()->get('apply_id') }}&visa_id={{ request()->get('visa_id') }}&user_id={{ request()->get('user_id') }}&parent_id_show=' + parent_id,
                    success: function (data) {
                        let labels = data.labels;
                        console.log(labels)
                        $("#apply_label_badge").html(generateSelected(labels));

                        runAnimation('stepApplyCard', 'animate__headShake')

                        function generateSelected(labels) {
                            let step_duration = labels?.apply?.label?.step_duration ? labels?.apply?.label?.step_duration : 0;

                            if (labels?.apply?.label?.step_duration == 0) {
                                step_duration = labels?.apply?.last_label_duration?.step_duration_by_apply
                                    ? labels?.apply?.last_label_duration?.step_duration_by_apply
                                    : 0;
                            }
                            //15
                            let extends_date = labels?.apply?.last_label_duration?.extends_date
                                ? labels?.apply?.last_label_duration?.extends_date
                                : 0;

                            //15
                            // let final_date_number = labels?.apply_current_label?.extends_date
                            //     ? labels?.apply_current_label?.extends_date
                            //     : parseInt(step_duration) + parseInt(extends_date);

                            //13
                            // let number_of_past_days = (parseInt(labels?.last_label_durations?.number_of_past_days))
                            //     ? (parseInt(labels?.last_label_durations?.number_of_past_days))
                            //     : 0;



                            // let remaining_days = (parseInt(labels?.apply?.last_label_duration?.remaining_days))
                            //     ? (parseInt(labels?.apply?.last_label_duration?.remaining_days))
                            //     : 0;
                            let boxClass = "border-right-5"
                            let styleBox = `border-right-color: ${labels?.selected?.bg_color} !important;`;
                            // console.log(number_of_past_days,final_date_number)
                            if (labels?.apply_current_label?.is_passed) {
                                boxClass = "border bg-soft-danger border-danger";
                                styleBox = "";
                            }

                            let ParentName = '';
                            if (labels?.selected?.parent_id && labels?.selected?.parent_id > 0) {
                                let Parent = labels.list.filter((i) => i.id == labels.selected.parent_id)[0];
                                ParentName = Parent.name;
                            }

                            let row = `<div class="card col-12 d-block mb-2 bg-light rounded-3 p-2 ${boxClass}" id="stepApplyCard" style="${styleBox}">
                            <i class="fas fa-external-link-alt text-muted position-absolute " style="left:10px"></i>
                            <div class="row mb-2 pe-3">
                                <div class="col-12">
                                    ${ParentName != '' ? `<p class="m-0 text-dark fw-bold mb-1">${ParentName}</p>` : ''}
                                    <p class="m-0 text-dark">
                                        ${ParentName != '' ? `<i class="fas fa-angle-left" style="color: ${labels?.selected?.bg_color}"></i>` : ''}
                                        ${labels?.selected ? labels?.selected?.name : "نا مشخص"}
                                    </p>
                                </div>



                            </div>
                            <div class="row ">
                                <div class="col-12 col-lg-7">
                                    <p class="m-0 mb-1">
                                        <i class="fa fa-clock " style="color:${labels?.selected?.bg_color};text-shadow: 0px 0px 2px #bebebe;"></i>
                                        <span class="fw-bold">
                                       ${labels?.apply_current_label?.extends_date ? labels?.apply_current_label?.extends_date : step_duration}
                                    </span>
                                        <span class="fw-light">
                                          {{ __("Days step deadline") }}
                            </span>

                                    </p>
                                     <p class="m-0    ${
                                labels?.apply?.last_label_duration?.show_created_at ? "" : "d-none"}" title="${labels?.apply?.last_label_duration?.show_created_at_jalali}">
                                <i class="fa fa-plus-circle "  style="color:${labels?.selected?.bg_color};text-shadow: 0px 0px 2px #bebebe;"></i>
                                         <span class="font-10">
                                         {{ __("Date of entering the stage") }}</span>
                            <span class=" font-12 fw-bold">${
                                labels?.apply_current_label?.show_created_at
                                    ? labels?.apply_current_label?.show_created_at
                                    : ""
                            }</span>
                            </p>
                            </p class="">
${
                                labels?.apply_current_label?.extends_date  > 0
                                    ? `<p class="m-0">
                                        <i class="fa fa-plus-circle "  style="color:${labels?.selected?.bg_color};text-shadow: 0px 0px 2px #bebebe;"></i>
                                        <span class="fw-bold">
                                        ${labels?.apply_current_label?.extends_date}
                                    </span>
                                        <span class="fw-light">
                                       روز اضافه شده تا کنون
                                    </span>
                                    </p>` : ``
                            }
</p>
                                </div>
                                <div class="col-12 col-lg-5 border-right-1" style="    border-color: #dfdfdf !important;">

                                    <p class="text-center m-0 d-block "  dir="rtl">
                                        <span >
                                        <span class="font-18 fw-bold"  title="">${labels?.apply_current_label?.day_in_step??0}</span>

                                        <span style="">{{ __("The number of days in the stage") }}</span>
                                        </span>

                                    </p>
                                </div>
                            </div>
                        </div>`;
                            return row;

                        }

                    },
                });
            }

            function sendTrelloLabel(boject, id) {
                let parameter = 'type=label&apply_id={{ request()->get('apply_id') }}&user_id={{ request()->get('user_id') }}&visa_id={{ request()->get('visa_id') }}&label_id=' + id;
                $.ajax({
                    url: '{{ route('trello.store') }}',
                    type: 'post',
                    _method: 'POST',
                    data: parameter + '&_token={{ csrf_token() }}',
                    success: function (data) {
                        showTrelloModel()
                    },
                });
            }


            function updateCaseStatus(id, case_status) {
                showLoading(true);
                const fullUrl = "{{url('apply/update-case-status')}}" + '/' + id;
                ajaxSender(fullUrl, "POST", "POST", "case_status=" + case_status, function (response) {
                    flash(response.message, 'success');
                    $('#case_status_text').text(response.data.case_status_translation);
                    if (response.data.case_status == 'active') {
                        $('#case_status').removeClass('text-danger');
                        $('#case_status').addClass('text-success');
                    } else {
                        $('#case_status').addClass('text-danger');
                        $('#case_status').removeClass('text-success');
                    }
                    showLoading(false);
                });
            }

            function updateApplyStatus(id, status) {
                showLoading(true);
                const fullUrl = "{{url('apply/update-status')}}" + '/' + id;
                ajaxSender(fullUrl, "POST", "POST", "status=" + status, function (response) {
                    flash(response.message, 'success');
                    $('#apply_status_text').text(response.data.status.replace('_', '  '));
                    $("#updateApplyStatusSection")
                        .removeClass('bg-soft-danger bg-soft-success bg-light bg-soft-primary bg-soft-warning');
                    $('#apply_status').removeClass('text-success text-primary text-danger text-warning text-secondary');
                    if (response.data.status == 'refused' || response.data.status == "rescinded") {
                        $('#apply_status').addClass('text-danger');
                        $("#updateApplyStatusSection").addClass('bg-soft-danger')
                    } else if (response.data.status == 'in_progress') {
                        $('#apply_status').addClass('text-primary');
                        $("#updateApplyStatusSection").addClass('bg-soft-primary')
                    } else if (response.data.status == 'granted') {
                        $('#apply_status').addClass('text-success');
                        $("#updateApplyStatusSection").addClass('bg-soft-success')
                    } else if (response.data.status == 'pend') {
                        $('#apply_status').addClass('text-warning');
                        $("#updateApplyStatusSection").addClass('bg-soft-success')
                    } else {
                        $('#apply_status').addClass('text-secondary');
                        $("#updateApplyStatusSection").addClass('bg-light')
                    }
                    showLoading(false);

                    if ($("#statusApplySection").length) {
                        $("#statusApplySection").val(status).change();
                    }
                });
            }

            function updateApplyContractStatus(id, status) {
                showLoading(true);
                const fullUrl = "{{url('apply/update-contract-status')}}" + '/' + id;
                ajaxSender(fullUrl, "POST", "POST", "contract_status=" + status, function (response) {
                    flash(response.message, 'success');
                    $('#apply_contract_status_text').text(response.data.contract_status.replace('_', '  '));
                    $("#updateApplyContractStatusSection").removeClass('bg-soft-danger bg-soft-success');
                    $('#apply_contract_status').removeClass('text-success text-danger');
                    if (response.data.contract_status == 'close' || response.data.contract_status == "terminated") {
                        $('#apply_contract_status').addClass('text-danger');
                        $("#updateApplyContractStatusSection").addClass('bg-soft-danger')
                    } else if (response.data.contract_status == 'open') {
                        $('#apply_contract_status').addClass('text-success');
                        $("#updateApplyContractStatusSection").addClass('bg-soft-success')
                    }
                    showLoading(false);
                    if ($("#updateApplyContractStatusSection").length) {
                        $("#updateApplyContractStatusSection").val(status).change();
                    }
                });
            }
        </script>
    @endpush
@endif

