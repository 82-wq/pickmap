@role("executionAgent188|ExecutionAget888|superAdmin|executionAgent")
@can('applylineups.index')
    <div class="card rounded-3 p-3 h-100">
        <h5 class="fw-semibold mb-2">{{ __('Deadline for starting a business') }}</h5>
        @if(!empty($Calculations->first()))
            <table class="table base-table nowrap w-100">
                <thead>
                    <tr>
                        <th class="fw-normal">{{__("Client")}}</th>
                        <th class="fw-normal">{{__("Date")}}</th>
                        <th class="fw-normal text-end">{{__("Action")}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($Calculations as $key => $value)
                        <tr>
                            <td>
                                <a href="{{url("applies/" . $value->apply->id . "?section=apply&visa_id=" . $value->apply->visa_id . "&user_id=" . $value->apply->user_id . "&apply_id=". $value->apply->id)}}">
                                    <div class="d-flex align-items-center gap-2">
                                        <h5 class="font-14 text-over my-0">{{ $value->apply->user->full_name }}</h5>
                                    </div>
                                </a>
                            </td>
                            <td>{{ $value->show_date}}</td>
                            <td class="text-end">
                                <a id="btn_deadline_for_business{{ $value->id }}" onclick="updateDeadlineForBusiness({{ $value->id }})" class="btn btn-sm btn-soft-primary">{{ __("Change status") }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <h4 class="text-center d-block py-2 mt-4 bg-light">{{ __("No results to show") }}</h4>
        @endif
    </div>

    @push("js")
        <script>
            function updateDeadlineForBusiness(id) {
                $.confirm({
                    title: "{{__('Are you sure about the start of his business?')}}",
                    content: '',
                    buttons: {
                        confirm: {
                            btnClass: 'btn-success',
                            action: function () {
                                const fullPath = "{{ route('applylineups.update', ':path') }}";
                                const fullUrl = fullPath.replace(':path', id);

                                ajaxSender(fullUrl, "PATCH", "POST", "update_done_date=1", function (reponse) {
                                    flash(reponse.message, 'success');
                                    $("a#btn_deadline_for_business" + id).closest('tr').remove();
                                });
                            }
                        },
                        cancel: function () {},
                    }
                });
            }
        </script>
    @endpush

@endcan
@endrole
