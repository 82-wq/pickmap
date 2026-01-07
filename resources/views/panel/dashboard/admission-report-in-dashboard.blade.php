@push('css')
    <style>
        .jconfirm-title {
            font-size: 18px !important;
            padding: 15px 0 !important;;
        }
    </style>
@endpush
<div class="card rounded-3 p-3 mb-3">
    <h5 class="fw-semibold mb-2">{{ __('Study visa grant') }}</h5>
    @if(!empty($list))
        <table class="table base-table nowrap w-100">
            <thead>
            <tr>
                <th class="fw-normal done">{{__("Name")}}</th>
                <th class="fw-normal">{{__("Name of educational institution")}}</th>
                <th class="fw-normal done">{{__("Start term")}}</th>
                <th class="fw-normal done">{{__("Date of visa grant")}}</th>
                <th class="fw-normal done">{{__("The date of the deletion and addition session")}}</th>
                <th class="fw-normal">{{__("Agent")}}</th>
                <th class="fw-normal">{{__("Sub Agent")}}</th>
                <th class="fw-normal">{{__("Follow up status")}}</th>
                <th class="fw-normal">{{__("Change Status")}}</th>
            </tr>
            </thead>
            <tbody>
            @foreach($list as $key => $value)
                <tr>
                    <td>
                        <a href="{{
    url('/applies').'/'.$value->apply_id.'?section=admission&visa_id='. $value->visa_id .'&user_id='.$value->user_id.'&apply_id='. $value->apply_id }}"
                           target="_blank" class="clientname">
                            {{ $value->user->full_name }}
                        </a>
                    </td>
                    <td>
                        @if(!empty($value->institute))
                            {{ \App\Models\Institute::query()->where(['id'=>$value->institute])->value('name') }}
                        @endif
                    </td>
                    <td>{{ $value->start_term_year . '-' . $value->start_term }}</td>
                    <td>{{ $value->show_date_of_visa_grant }}</td>
                    <td>{{ $value->show_deletion_and_addition_date?:'--' }}</td>
                    <td>{{ $value->agent == '0' ? '--' : $value->agent }}</td>
                    <td>{{ $value->sub_agent == '0' ? '--' : $value->sub_agent}}</td>
                    <td>{{ __($value->followup_status) }}</td>
                    <td>
                        <a href="javascript:void(0)" class="btn btn-sm btn-soft-primary"
                           {{--                                onclick="AdmissionReportChangeFollowUpStatus(this)"--}}
                           data-id="{{ $value->id }}"
                           data-apply_id="{{ $value->apply_id }}"
                           data-visa_id="{{ $value->visa_id }}"
                           data-user_id="{{ $value->user_id }}"
                           data-bs-toggle="modal"
                           data-bs-target="#admissionDashboardModal"
                           id="follow_up_status{{$value->id}}">
                            {{__("Change Status")}}
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <h4 class="text-center d-block py-2 mt-4 bg-light">{{ __("No results to show") }}</h4>
    @endif
</div>

@include('panel.admission.admissionDashboardModal')
@push('js')
    <script>
        // function AdmissionReportChangeFollowUpStatus(object){
        //     let parent = $(object).closest('tr');
        //     let id = $(object).attr('data-id');
        //
        //
        // }
        function AdmissionReportChangeFollowUpStatusOld(object) {
            let parent = $(object).closest('tr');
            let id = $(object).attr('data-id');
            $.confirm({
                title: '{{__("Are you sure to change status to Tracked?")}}',
                content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-primary',
                        text: '{{ __("Followed up") }}',
                        action: function () {
                            let url = `{{ url('/') }}/admission/update-follow-up-status/` + id;
                            let para = `&follow_up_status={{\App\Constants\AdmissionConstant::FOLLOW_UP_STATUS_FOLLOWED_UP}}&id=${id}`;
                            parent.find('a.clientname').append(loadingSpinner());
                            ajaxSender(url, 'post', 'post', para, function (res) {
                                let data = res.data;
                                if (data == true) {
                                    parent.remove();
                                } else {
                                    parent.find('.spsp').remove();
                                }
                            });
                        }
                    },
                    cancel: {
                        text: "{{__("Cancel")}}",
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
