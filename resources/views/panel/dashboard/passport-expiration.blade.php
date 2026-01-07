

    <div class="card rounded-3 p-3 mb-3">
        <h5 class="fw-semibold mb-2">{{ __('Passport Expiration reminder') }}</h5>
        @if(!empty($passport_expired_at->first()))
            <table class="table base-table nowrap w-100">
                <thead>
                    <tr>
                        <th class="fw-normal">{{__("Name")}}</th>
                        <th class="fw-normal">{{__("passport expiration date")}}</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($passport_expired_at as $key => $value)
                    <tr>
                        <td>
                            <a href="{{ url('/users').'/'.$value->id.'/edit' }}" target="_blank">
                                {{ $value->full_name }}
                            </a>
                        </td>
                        <td>{{ $value->show_passport_expired_at }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <h4 class="text-center d-block py-2 mt-4 bg-light">{{ __("No results to show") }}</h4>
        @endif
    </div>


