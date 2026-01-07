@role("executionAgent188|executionAgent888|superAdmin|executionAgent")
@can('applylineups.index')
    <div class="card rounded-3 p-3 h-100">
        <h5 class="fw-semibold mb-2">
            {{ __('Entering the second year of business') }}
            @if(!empty($Calculations->first()))
                ({{ $Calculations->count() }})
            @endif
        </h5>
        @if(!empty($Calculations->first()))
            <table class="table base-table nowrap w-100">
                <thead>
                <tr>
                    <th class="fw-normal">{{__("#")}}</th>
                    <th class="fw-normal">{{__("Client")}}</th>
                    <th class="fw-normal">{{__("Date")}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($Calculations as $key => $value)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="font-14 text-over my-0">{{ !empty($value->apply->user) ? $value->apply->user->full_name  : ''}}</h5>
                            </div>
                        </td>
                        <td>{{ $value->show_date }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <h4 class="text-center d-block py-2 mt-4 bg-light">{{ __("No results to show") }}</h4>
        @endif
    </div>


@endcan
@endrole
