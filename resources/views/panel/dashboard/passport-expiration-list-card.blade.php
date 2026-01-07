@can('applylineups.index')

    <div class="card rounded-3 p-3 mb-3">
        <h5 class="fw-semibold mb-2">{{ __('Passport Expiration reminder') }}</h5>
        @if(!empty($lineups->first()))
            <table class="table base-table nowrap w-100">
                <thead>
                <tr>
                    <th class="fw-normal">{{__("Client")}}</th>
                    <th class="fw-normal">{{__("Visa")}}</th>
                    <th class="fw-normal">{{__("File number")}}</th>
                    <th class="fw-normal">{{__("Passport type")}}</th>
                    <th class="fw-normal">{{__("passport expiration date")}}</th>
                    <th class="fw-normal invisible">{{__("Action")}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($lineups as $key => $value)
                    <tr>
                        <td>
                            <a href="{{ url('/applies') .'/'.  $value->apply->id .'/?section=applyLineup&visa_id='. $value->apply->visa_id.'&user_id='. $value->apply->user_id.'&apply_id='. $value->apply->id  }}" target="_blank">
                                {{ $value->apply->user->full_name }}
                            </a>
                        </td>
                        <td>
                            {{ $value->apply->visa->full_name }}
                        </td>
                        <td>{{ $value->apply->file_number }}</td>
                        <td>
                            {{$value->lineup->full_name }}
                        </td>
                        <td>{{ $value->show_date }}</td>
                        <td>
                            <a class="btn btn-sm btn-soft-primary" href="javascript:void(0);" data-id="{{ $value->id }}" data-bs-toggle="modal" data-bs-target="#showApplyLineupModal">{{ __("Notice follow up") }}</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <h4 class="text-center d-block py-2 mt-4 bg-light">{{ __("No results to show") }}</h4>
        @endif
    </div>


    @include('panel.applyLineup.showApplyLineupModal')
@endcan