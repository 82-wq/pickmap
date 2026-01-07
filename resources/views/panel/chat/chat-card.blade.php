@can('chats.index')
    <div class="col-md-12">
        <a href="{{ route('chats.index') }}">
            <div class="widget-rounded-circle card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="avatar-lg rounded-circle bg-soft-primary  border-primary  border">
                                <i class="fe-bell font-22 avatar-title text-primary "></i>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-end">
                                <h3 class="{{ $chat ? 'text-danger' : 'text-dark' }} mt-1">
                                    <span data-plugin="counterup">{{ $chat }}</span>
                                </h3>
                                <p class="{{ $chat ? 'text-danger' : 'text-muted' }}  mb-1 text-truncate">{{ __('New Chat') }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- end row-->
                </div>
            </div>
        </a>
        <!-- end widget-rounded-circle-->
    </div>
@endcan