@role("executionAgent188|ExecutionAget888|superAdmin|executionAgent")
<div class="card rounded-3 p-3 mb-3">
    <h5 class="fw-semibold mb-2">{{ __('Clients whose children have just turned 22 years old') }}</h5>
    @if(!empty($applyLineups->first()))
        <table class="table base-table nowrap w-100">
            <thead>
                <tr>
                    <th class="fw-normal">{{__("Client name")}}</th>
                    <th class="fw-normal">{{__("Visa")}}</th>
                    <th class="fw-normal">{{__("Family members")}}</th>
                    <th class="fw-normal">{{__("Birthdate")}}</th>
                    <th class="fw-normal invisible">{{__("Action")}}</th>
                </tr>
            </thead>
            <tbody>
            @foreach($applyLineups as $key => $value)
                <tr>
                    <td>
                        <a href="{{ url('/applies') .'/'.  $value->apply->id .'/?section=applyLineup&visa_id='. $value->apply->visa_id.'&user_id='. $value->apply->user_id.'&apply_id='. $value->apply->id  }}" target="_blank">
                            {{ $value->apply->user->full_name }}
                        </a>
                    </td>
                    <td>{{ $value->apply->visa->short_name }}</td>
                    <td>{{ $value->user->full_name }}</td>
                    <td>{{ $value->show_date }}</td>
                    <td>
                        <a class="btn btn-sm btn-soft-primary" href="javascript:void(0);"
                           onclick="updateOver22DoneDate({{ $value->id }})"
                           id="btn_over22_{{ $value->id }}">{{ __("I realized") }}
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

@push("js")
    <script>
        function updateOver22DoneDate(id) {
            $.confirm({
                title: "{{__('Checked out?')}}",
                content: '',
                buttons: {
                    {{__('Yes')}}: {
                        btnClass: 'btn-success',
                        action: function () {
                            const fullPath = "{{ route('applylineups.update', ':path') }}"
                            const fullUrl = fullPath.replace(':path', id)
                            ajaxSender(fullUrl, "PATCH", "POST", "update_done_date=1", function (reponse) {
                                flash(reponse.message, 'success')
                                $("a#btn_over22_" + id).closest('tr').remove()
                            });
                        }
                    },
                    {{__('Cancel')}}: function () {},
                }
            });
        }
    </script>
@endpush

@endrole
