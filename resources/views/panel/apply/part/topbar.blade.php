@if(!empty($apply->user))
    <div class="card mb-2 d-xs-none">
        <div class="card-body pt-1 pb-1">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-9 d-flex justify-content-between">
                    <div class="d-grid align-items-start cursor-pointer">
                        <div class="w-100 d-flex align-items-center">
                            <img src="{{ !empty($apply->user->avatar_url) ? $apply->user->avatar_url : ''  }}"
                                 class="d-flex align-self-center me-3 rounded-circle avatar-lg img-thumbnail user-avatar-in-apply"
                                 alt="profile-image" style="min-width: 70px;height: 70px;"/>
                            <h4 class="mt-2 d-inline-block font-20 h-100" id="topBarUserFullName">
                                {{ $apply->user->full_name  }}
                                <span class="d-block me-1 font-12 mt-2 text-muted">

{{--                                {{ $apply->user->relation_state == 'partner'? __("Partner Name"): '' }}--}}
                                <span class="d-inline-block fw-bold" id="topBarUserPartnerName">
                                    @if($apply->user->relation_state === 'single')
                                        {{__("single")}}
                                    @elseif($apply->user->relation_state === 'married')
                                        @php
                                            if($apply->user->partner_id != null){
                                                $partner =  \App\Models\User::query()->where(['id'=>$apply->user->partner_id])->first();
                                                echo __("married").'-'. (!empty($partner) ? $partner->full_name : '');
                                            }else{
                                                echo __("married").':'. 'همسر یافت نشد!';
                                            }
                                        @endphp
                                    @elseif($apply->user->relation_state === 'partner')
                                        {{__('relation_state_partner')}}
                                    @elseif($apply->user->relation_state === 'divorce')
                                        {{__('relation_state_divorce')}}
                                    @elseif($apply->user->relation_state === 'deceased_spouse')
                                        پارتنر فوت شده
                                    @else
                                        {{__("Not defined yet")}}
                                    @endif
                                </span>
                            </span>
                            </h4>

                        </div>
                    </div>
                    <div class="">
                        <div class="d-flex align-items-center mt-2">
                         <span class="me-1 font-20">
                            <i class="fas fa-envelope-open-text"></i>
                        </span>
                            <a onclick="copyToClipboard(this)"
                               class="font-16 d-inline-block  fw-bold   h-100 h-color-red text-secondary"
                               id="topBarUserEmail">
                                {{$apply->user->email}}
                            </a>
                        </div>
                        <div class="d-flex align-items-center">
                        <span class="me-1 font-20">
                            <i class="fas fa-mobile-alt"></i>
                        </span>
                            <a onclick="copyToClipboard(this)"
                               class="font-16 d-block  fw-bold   h-100 h-color-red text-secondary" id="topBarUserEmail">
                                {{$apply->user->mobile}}
                            </a>
                        </div>
                    </div>
                    <div class="">
                        <div class="d-flex align-items-start font-16 mt-2">
                        <span class="me-1 font-20">
                            <i class="fas fa-id-card"></i>
                        </span>
                            <span onclick="copyToClipboard(this)" class="font-16   d-inline-block fw-bold  h-100"
                                  id="topBarUserPassportNumber" dir="ltr">
                            {{$apply->user->national_code}}
                        </span>
                        </div>
                        <div class="d-flex align-items-start font-16">
{{--                            @if(isset($apply) && $apply->user->residence_status == 'offshore')--}}
{{--                                <span class=" badge badge-soft-success rounded-3  py-1 px-2"><i--}}
{{--                                        class="fa fa-home"></i> {{ __("offshore") }}</span>--}}
{{--                            @elseif(isset($apply) &&  $apply->user->residence_status == 'onshore')--}}
{{--                                <span class=" badge badge-soft-primary rounded-3  py-1 px-2"><i--}}
{{--                                        class="fa fa-home"></i> {{ __("onshore") }}</span>--}}
{{--                            @endif--}}
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="text-center button-list d-flex justify-content-end">
                        @can('users.edit')
                            <a href="{{ url('/users-v2').'/'.$apply->user->id.'/edit?user_id='.$apply->user->id.'&section=identityInformation'}}"
                               title="{{ __("Edit User") }}"
                               class="btn btn-soft-primary waves-effect mb-2 waves-light rounded-3 font-14">
                                {{ __('Edit Profile') }}
                                <i class="fe-edit"></i>
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
