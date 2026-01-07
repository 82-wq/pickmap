@push('css')
    <style>
        .apply-bottom-menu {
            position: fixed;
            right: 0;
            width: 100%;
            bottom: 0;
            z-index: 1002;
            background: #f8f8f8;
            height: 50px;
            overflow: hidden;
            box-shadow: 0px -2px 9px 3px #e7e7e7;
        }

        .apply-bottom-menu-button {
            display: block;
            text-decoration: none;
            padding: 13px 10px;
            font-size: 18px;
        }

        @media screen AND (min-width: 576px) {
            .apply-bottom-menu {
                display: none;
            }
        }
    </style>
@endpush

<div class="apply-bottom-menu">
    <div class="row" style="border: 1px solid #ccc">
        <div class="col-sm-12 d-flex align-content-center justify-content-center" style="height: 50px">
            <a href="javascript:void(0)" class="apply-bottom-menu-button">
                <i class="fe-list"></i>
                <span>{{ __("Apply menu") }}</span>
            </a>
        </div>
    </div>
    <div class="row" style="height: 100vh;">
        <ul class="ub-sidebar-menu apply-menu overflow-scroll"
            style="overflow-x: hidden !important;overflow-y: scroll !important;height: 90%;">
            @can('users.show')
                <li>
                    <a class="text-decoration-none d-flex "
                       href="{{ route('users.edit',['user'=>$apply->user_id]) }}">
                        <i class="fe-user  me-2"></i>
                        {{ __("User profile") }}
                    </a>
                </li>
            @endcan
            @can('filenotes.show')
                <li>
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'filenote' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=filenote&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-edit-1  me-2"></i>
                        {{ __("File Note") }}
                    </a>
                </li>
            @endcan
            @can('tickets.show')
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
            @if($apply->visa_id == 1)
                <li class="">
                    <a class="text-decoration-none  d-flex {{ request()->get('section') == 'business-information' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=business-information&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-info me-2"></i>
                        {{ __("Business information") }}
                    </a>
                </li>
            @endif
            @can('applies.show')
                <li>
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyFamily' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=applyFamily&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-users me-2"></i>
                        {{ __("companions") }}
                    </a>
                </li>
            @endcan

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

            @if($apply->visa_id == 8)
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
            {{--                @can('executive.show')--}}
            {{--                    <li class="">--}}
            {{--                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'userStepExecutive' ? 'active' : 'text-muted' }}"--}}
            {{--                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=userStepExecutive&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">--}}
            {{--                            <i class="fe-check-square me-2"></i>--}}
            {{--                            {{ __("Executive Step") }}--}}
            {{--                        </a>--}}
            {{--                    </li>--}}
            {{--                @endcan--}}
            {{--                @can('accounting.show')--}}
            {{--                    <li class="">--}}
            {{--                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'userStepAccounting' ? 'active' : 'text-muted' }}"--}}
            {{--                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=userStepAccounting&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">--}}
            {{--                            <i class="fe-sliders me-2"></i>--}}
            {{--                            {{ __("Accounting Step") }}--}}
            {{--                        </a>--}}
            {{--                    </li>--}}
            {{--                @endcan--}}


            @can('applylineups.show')
                <li>
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyLineup' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=applyLineup&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{$apply->id}}">
                        <i class="fe-calendar me-2"></i>
                        {{ __("Important Date") }}
                    </a>
                </li>
            @endcan

            {{--                @can('medias.show')--}}
            {{--                    <li class="">--}}
            {{--                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'media' ? 'active' : 'text-muted' }}"--}}
            {{--                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=media&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">--}}
            {{--                            <i class="fe-folder me-2"></i>--}}
            {{--                            {{ __('Document list') }}--}}
            {{--                        </a>--}}
            {{--                    </li>--}}
            {{--                @endcan--}}
            @can('medias.show')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'applyMedia' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=applyMedia&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-folder me-2"></i>
                        {{ __('Document list') }}
                    </a>
                </li>
            @endcan
            @can('filemanager.show')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'filemanager' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=filemanager&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-folder-plus me-2"></i>
                        {{ __('Apply File manager') }}
                    </a>
                </li>
            @endcan
            @can('reservations.show')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'reservation' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=reservation&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-aperture me-2"></i>
                        {{ __("Reserved Services 5X") }}
                    </a>
                </li>
            @endcan
            @can('installments.show')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'installment' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=installment&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-dollar-sign me-2"></i>
                        {{ __("Installment") }}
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
            @can('contactus.show')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'introduction' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=contactus&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-share-2 me-2"></i>
                        {{ __("Contact Us") }}
                    </a>
                </li>
            @endcan
            @can('critics_and_suggestions.show')
                <li class="">
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'introduction' ? 'active' : 'text-muted' }}"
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
                    <a class="text-decoration-none d-flex {{ request()->get('section') == 'call' ? 'active' : 'text-muted' }}"
                       href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=call&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                        <i class="fe-phone-call me-2"></i>
                        {{ __("Monthly Calls") }}
                    </a>
                </li>
            @endcan
        </ul>
    </div>
</div>

@push('js')
    <script>
        let applyBottomMenuMinHeight = 50;
        let applyBottomMenu = $(".apply-bottom-menu");
        let applyBottomMenuButton = applyBottomMenu.find('.apply-bottom-menu-button');

        $(applyBottomMenuButton).on('click', function () {
            if (applyBottomMenu.height() <= applyBottomMenuMinHeight) {
                applyBottomMenu.animate({"height": "100vh"}, 250);
                applyBottomMenuButton.find('span').html("{{ __("Close") }}");
                applyBottomMenuButton.find('i').attr("class", "fe-chevron-down");
                $("body").addClass('overflow-hidden');

            } else {
                applyBottomMenu.animate({"height": "50px"}, 250);
                applyBottomMenuButton.find('span').html("{{ __("Apply menu") }}");
                applyBottomMenuButton.find('i').attr("class", "fe-list");
                $("body").removeClass('overflow-hidden');
            }
        });
    </script>
@endpush
