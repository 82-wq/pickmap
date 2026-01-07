@can('installmentlogs.index')

    <div class="card rounded-3 p-3 mb-3">
        <h5 class="fw-semibold mb-2">{{ __('Installments paid by the client') }}</h5>
        @if(!empty($installments->first()))
            <table class="table base-table nowrap w-100">
                <thead>
                    <tr>
                        <th class="fw-normal">{{__("Client")}}</th>
                        <th class="fw-normal">{{__("Visa")}}</th>
                        <th class="fw-normal">{{__("Title")}}</th>
                        <th class="fw-normal">{{__("Price")}}</th>
                        <th class="fw-normal invisible">{{__("Action")}}</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($installments as $key => $value)
                    <tr>
                        <td>
                            <a href="{{ url('/applies') .'/'.  $value->installment->apply->id .'/?section=installment&visa_id='. $value->installment->apply->visa_id.'&user_id='. $value->installment->apply->user_id.'&apply_id='. $value->installment->apply->id  }}" target="_blank">
                                {{ $value->installment->user->full_name }}
                            </a>
                        </td>
                        <td>{{ $value->installment->visa->short_name }}</td>
                        <td>{{ $value->installment->full_name }}</td>
                        <td>{{ $value->installment->show_price }}</td>
                        <td>
                            <a id="btn_installments_paid_by_the_client_row_{{ $value->id }}" class="btn btn-sm btn-soft-primary" href="javascript:void(0);" onclick="updateInstallmentLogDoneDate({{ $value->id }})">{{ __("I realized") }}</a>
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
            function updateInstallmentLogDoneDate(id) {
                $.confirm({
                    title: "{{__('Checked out?')}}",
                    content: '',
                    buttons: {
                        {{__('Yes')}}: {
                            btnClass: 'btn-success',
                            action: function () {
                                const fullPath = "{{ route('installmentlogs.update', ':path') }}"
                                const fullUrl = fullPath.replace(':path', id)
                                ajaxSender(fullUrl, "PATCH", "POST", "update_done_date=1", function (reponse) {
                                    flash(reponse.message, 'success')
                                    $("a#btn_installments_paid_by_the_client_row_" + id).closest('tr').remove()
                                });
                            }
                        },
                        {{__('Cancel')}}: function () {},
                    }
                });
            }
        </script>
    @endpush

@endcan
