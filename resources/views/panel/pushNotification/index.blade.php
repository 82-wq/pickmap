@extends(panelBladeType(), ["page_title"=> __('Push Notification')])


@section('content')
    <div class="container-fluid" id="TicketIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Push Notification'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.pushNotification.filter')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.pushNotification.createPushNotificationModal')
@endsection
