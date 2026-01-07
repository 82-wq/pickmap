@role("executionAgent188|ExecutionAget888|superAdmin|executionAgent")
@can('applylineups.index')
    <div class="card rounded-3 p-3 h-100">
        <h5 class="fw-semibold mb-2">{{ __('Australia arrival reminder') }}</h5>
        @if(!empty($Calculations->first()))
            <table class="table base-table nowrap w-100">
                <thead>
                <tr>
                    <th class="fw-normal">{{__("Client")}}</th>
                    <th class="fw-normal">{{__("Date of entry into the state")}}</th>
                    <th class="fw-normal text-end">{{__("Action")}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($Calculations as $key => $value)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="font-14 text-over my-0">{{ $value->apply->user->full_name }}</h5>
                            </div>
                        </td>
                        <td>{{ $value->show_date}}</td>
                        <td class="text-end">
                            <a href="{{ url($value->apply->apply_medias[0]->file )}}" class="btn btn-sm btn-soft-primary">{{ __("plane ticket") }}</a>
                        </td>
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
