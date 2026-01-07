@if(!empty($object->activities))
    <button class="btn btn-soft-primary waves-effect waves-light {{ isset($button_class) ? $button_class : '' }}" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
        {{ __("Activitie Log") }}
    </button>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasRightLabel" >{{ __("Activitie Log") }}</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">

            @foreach($object->activities as $activity)
                @if(!empty($activity->causer))
                <p class="d-block m-0 py-1">
                    @if($activity->log_name == 'update' || $activity->description == 'updated')
                        <b class="text-info">
                            <i class="icon-info"></i>
                            {{ __("Updated by") }} :
                            <span class="text-secondary">{{ $activity->causer->full_name }}</span>
                        </b>
                    @elseif($activity->log_name == 'delete' || $activity->description == 'deleted')
                        <b class="text-danger">
                            <i class="icon-info"></i>
                            {{ __("Deleted by") }} :
                            <span class="text-secondary">{{ $activity->causer->full_name }}</span>
                        </b>
                    @elseif($activity->log_name == 'create' || $activity->description == 'created')
                        <b class="text-success">
                            <i class="icon-info"></i>
                            {{ __("Created by") }} :
                            <span class="text-secondary">{{ $activity->causer->full_name }}</span>
                        </b>
                    @endif
                </p>
                <span class="font-11 text-secondary d-block">Log Created Time : {{ $activity->created_at }}</span>
                <span class="font-11 text-secondary d-block mt-2">More Info</span>
                <meysam class="codeShow">{{  strip_tags(json_encode($activity->properties, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)) }}</meysam>
                <hr>
                @endif
            @endforeach

        </div>
    </div>
@endif
