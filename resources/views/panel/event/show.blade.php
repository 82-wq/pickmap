@extends(panelBladeType(), ["page_title"=> __('Events')])

@section('content')
    <div class="container-fluid" id="EventIndexParent">
        @component('components.html.breadcrumb',[

            'active'=> __('Events') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-hover table-responsive">
                            <thead>
                                <tr>
                                    <th>{{ __("Avatar") }}</th>
                                    <th>{{ __("Client") }}</th>
                                    <th>{{ __("Registered Date") }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $register)
                                <tr>
                                    <td>
                                        <img src="{{ $register->user->avatar_url }}" class="avatar-xs" alt="">
                                    </td>
                                    <td>
                                        <a href="{{ url('/users-v2/'.$register->user->id.'/edit?user_id='.$register->user->id).'&section=identityInformation' }}">
                                            {{ $register->user->full_name }}
                                        </a>
                                    </td>
                                    <td>{{ $register->show_created_at }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-body">
                        {!! $data->links('vendor.pagination.bootstrap-4') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
