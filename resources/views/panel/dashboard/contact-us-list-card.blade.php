@can('contactus.index')
    <div class="card rounded-3 p-3 mb-3">
        <h5 class="fw-semibold mb-2">{{ __('Contact us') }}</h5>
        @if(!empty($Calculations))
            <table class="table base-table nowrap w-100">
                <thead>
                <tr>
                    <th class="fw-normal">{{ __("Client name") }}</th>
                    <th class="fw-normal">{{ __("Contact with") }}</th>
                    <th class="fw-normal">{{ __("Content") }}</th>
                    <th class="fw-normal">{{ __("Status") }}</th>
                    <th class="fw-normal">{{ __("Created at") }}</th>
                    <th class="fw-normal invisible">{{ __("Action") }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($Calculations as $key => $value)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $value["avatar_url"] }}" width="36px" height="36px" class="rounded-pill"
                                     alt="">
                                <h5 class="text-over my-0">{{ $value["full_name"] }}</h5>
                            </div>
                        </td>
                        <td>{!! $value["show_contact_with"] !!}  </td>
                        <td class="text-over">{!! $value["context"] !!}</td>
                        <td>{!! $value["status"] !!}</td>
                        <td>{!! $value["show_created_at"] !!}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-soft-primary" href='javascript:void(0);'
                               data-id="{{ $value["id"] }}" data-bs-toggle='modal' data-position="dashboard"
                               data-bs-target="#showContactUsModal"
                               id="btn_contact_us_{{ $value["id"] }}">{{ __("View request") }}</a>
                        </td>
                    </tr>
                @endforeach


                </tbody>
            </table>
        @else
            <h4 class="text-center d-block py-2 mt-4 bg-light">{{ __("No results to show") }}</h4>
        @endif
    </div>

    @include('panel.contactUs.showContactUsModal')


    @push('js')
        <script>
            let TrContactUsEvent = null;

            function removeContactTr() {
                $(TrContactUsEvent).closest('tr')[0].remove();
            }

        </script>
    @endpush


@endcan