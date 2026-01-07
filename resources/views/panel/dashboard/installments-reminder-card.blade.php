@can('installments.index')
    <h5 class="fw-semibold mb-2">{{ __('Installment reminder') }}</h5>
    <table class="table base-table nowrap w-100">
        <thead>
        <tr>
            <th class="fw-normal">{{__("Client")}}</th>
            <th class="fw-normal">{{__("Date")}}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($Calculations as $key => $value)
            @if(!empty($value->apply))
                <tr>
                    <td>
                        <a href="{{ url('/applies') .'/'.  $value->apply->id .'/?section=filenote&visa_id='. $value->apply->visa_id.'&user_id='. $value->apply->user_id.'&apply_id='. $value->apply_id  }}"
                           target="_blank">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ !empty($value->apply->user) && $value->apply->user->avatar_url ?   $value->apply->user->avatar_url : '#'}}" width="36px" height="36px"
                                     class="rounded-pill" alt="">
                                <h5 class="my-0">{{ !empty($value->apply->user) && $value->apply->user->full_name ? $value->apply->user->full_name : '---' }}</h5>
                            </div>
                        </a>
                    </td>
                    <td>{{ $value->reminder_date_show }}</td>
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>

@endcan
