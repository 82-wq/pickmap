<style>
    .transform-select-label.show {
        transform: translate(0px, 39px) !important;
        top: 10px !important;
    }

    .updateLastReviewDate-dro {
        margin: 0px;
        transform: unset !important;
        width: 100%;
        top: 40px !important;
    }
</style>
@if(request()->has('visa_id'))

    <div class="card p-2">
        <div class="d-flex align-items-center justify-content-between">
            @if($apply->package)
                <img src="{{$apply->package->packages_image_url}}"
                     height="20px">
            @endif
            <h3 dir="ltr"
                class="text-end flex-fill px-1"><b>{{ $apply->visa->short_name }}</b>
                <small>{{ $apply->visa->type }}</small></h3>
        </div>
        <div class="d-flex align-items-center justify-content-between mx-1 mb-2">
            <p class="font-13 m-0">
                <span>{{ __("Main applicant") }}: <b>{{ __($apply->main_applicant) }}</b></span>
            </p>
            <div>
                <span
                    class="badge  {{ $apply->status == 'open' ? 'bg-success' : 'bg-danger' }}">{{ $apply->status_fa }}</span>
                <span class="badge bg-blue">{{ $apply->contract_type }}</span>
            </div>
        </div>
        <div
            class="d-flex align-items-center justify-content-between bg-light rounded-3 p-1 ps-2 mb-3 position-relative">


            <p id="the_latest_revision"
               class="flex-fill mb-0 @if(!$apply->show_last_review_date) d-none @endif">{{__("The latest revision in")}}
                <b id="span_show_last_review_date">{{ $apply->show_last_review_date }}</b> {{__("By")}}
                <img class="rounded-circle {{ !$apply->lastUserReview ? 'd-none' : ''}}"
                     src="{{$apply->lastUserReview ? $apply->lastUserReview->avatar_url : ''}}"
                     title="{{$apply->lastUserReview ? $apply->lastUserReview->fullname : ''}}"
                     height="24px"
                     width="24px"
                     id="last_user_review">
            </p>
            <p id="update_after_review"
               class="flex-fill mb-0 @if($apply->show_last_review_date) d-none @endif">{{__("Update after review")}}</p>


            <button type="button"
                    class="btn btn-sm border-0 lh-1 p-1 btn-soft-secondary waves-effect waves-light"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="true">
                <i class="fe-refresh-cw"></i>
            </button>
            <div class="dropdown-menu rounded-3 updateLastReviewDate-dro"
                 data-popper-placement="bottom-start">
                <p class="text-start d-block px-1 mb-1 py-1">{{__('Are you sure of the update, the last check date?')}}</p>
                <div class="row mb-1">
                    <div class="col pe-1">
                        <button class="btn btn-light w-100">
                            {{ __("Cancel") }}
                        </button>
                    </div>
                    <div class="col ps-1">
                        <button class="btn btn-primary w-100"
                                onclick="updateLastReviewDate({{$apply->id}})">
                            {{ __("Update") }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
        <div class="bg-light rounded-3 p-2">
            <div class="d-flex align-items-center justify-content-between mx-1">
                <small class="flex-fill text-muted my-1">{{ __("File number") }}</small>
                <b class="text-dark my-1">{{$apply->file_number}}</b>
            </div>
            @if($apply->visa->short_name == "888")
                <div class="d-flex align-items-center justify-content-between mx-1">
                    <small class="flex-fill text-muted my-1">{{ __("Start of the first year of business") }}</small>
                    <b class="text-dark my-1">{{ !empty($StartingDateOfBusiness->show_date) ? $StartingDateOfBusiness->show_date : __("---") }}</b>
                </div>
                <div class="d-flex align-items-center justify-content-between mx-1">
                    <small class="flex-fill text-muted my-1">{{ __("Start of the second year of business") }}</small>
                    <b class="text-dark my-1">{{ !empty($StartingDateOfSecondYearOfBusiness->show_date) ? $StartingDateOfSecondYearOfBusiness->show_date : __("---") }}</b>
                </div>
            @endif
            <div class="d-flex align-items-center justify-content-between mx-1 mt-2">
                <h3 class="d-flex align-items-center gap-1 m-0"><small>{{ __("Residual credit FiveX") }}:</small>
                    <b id="5x-credit">{{ preDollar(number_format($apply->balance_gift_wallet)) }}</b></h3>
                <a href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=reservation&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}&modal_open_id=balanceGiftWalletModal"><small>{{ __('View details') }}
                        <i class="fe-arrow-left"></i></small></a>
            </div>
            <div class="bg-soft-primary rounded-pill p-1 m-1">
                <div class="progress-bar"
                     style="width: {{ number_format($apply->percentage_gift_wallet) }}%"></div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 mt-2">
            <div class="flex-fill">
                <div class="btn-group dropdown show d-flex gap-1">
                    <div class="btn-group dropstart">
                        <div class="btn-group flex-fill">
                            <div class="dropstart"
                                 role="group">
                                <button type="button"
                                        class="btn btn-light font-12 h-100 dropdown-toggle dropdown-toggle-split waves-effect waves-light position-relative"
                                        data-bs-toggle="dropdown"
                                        aria-haspopup="true"
                                        aria-expanded="false">
                                    <i class="mdi mdi-chevron-down"></i></button>
                                <div class="dropdown-menu transform-select-label"
                                     style="position: absolute; top: 0px; right:  0;transform: translate(0px, 39px) !important;"></div>
                            </div>
                        </div>
                    </div>
                    <div id="apply_label_badge"
                         class="font-12 pe-none flex-fill"
                         dir="rtl"></div>
                </div>
            </div>
            <div class="bg-white rounded-2">
                <button class="btn btn-soft-primary border-0 font-12 waves-effect waves-light"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#quickAdminMissionModal">
                    {{__("Admin steps")}}
                </button>
            </div>
        </div>
    </div>

    <div class="card d-xs-none">
        <div class="card-body">
            <ul class="ub-sidebar-menu apply-menu"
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
                        <a class="text-decoration-none d-flex {{ request()->get('section') == 'contactus' ? 'active' : 'text-muted' }}"
                           href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=contactus&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}">
                            <i class="fe-share-2 me-2"></i>
                            {{ __("Contact Us") }}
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
                        $(".transform-select-label").html(generateLabel(labels));
                        $("#apply_label_badge").html(generateSelected(labels.selected));

                        function generateSelected(selected) {
                            let row = '<div class="w-100 d-block m-auto">';
                            row += '<button type="button" style="background: ' + selected.bg_color + ';color:' + selected.text_color + ';direction: {{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }};" class="btn waves-effect waves-light font-12 w-100">';
                            row += selected ? selected.name : __("Unknown");
                            row += '</button>';
                            row += '</div>';

                            return row;

                        }

                        function generateLabel(labels) {
                            let row = '';
                            if (labels.list.length > 0) {
                                $.each(labels.list, function (key, value) {
                                    row += '<a href="javascript:void(0);" onclick="sendTrelloLabel(this,' + value.id + ');" style="width:300px;background:' + value.bg_color + ';color:' + value.text_color + ';direction:{{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }};" data-text-color="' + value.text_color + '" data-bg-color="' + value.bg_color + '" data-text="' + value.name + '"            class="dropdown-item">';
                                    row += '<span class="text-wrap">' + value.name + '</span>';
                                    row += value.is_check ? "<i class='fe-check'></i>" : '';
                                    row += '</a>';

                                });
                            }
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

            function updateLastReviewDate(id) {
                showLoading(true);
                const fullUrl = "{{url('apply/update-last-review-date')}}" + '/' + id;
                ajaxSender(fullUrl, "POST", "POST", "update_done_date=1", function (reponse) {
                    flash(reponse.message, 'success');
                    showLoading(false);
                    $('#span_show_last_review_date').text(reponse.data.show_last_review_date)
                    $('#last_user_review').attr('src', reponse.data.avatar_url)
                    $('#last_user_review').attr('title', reponse.data.fullname)
                    $('#last_user_review').removeClass('d-none')
                    $('#the_latest_revision').removeClass('d-none')
                    $('#update_after_review').addClass('d-none')
                });
            }
        </script>
    @endpush
@endif
