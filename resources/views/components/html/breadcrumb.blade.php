@if((isset($breadcrumb) ? $breadcrumb : true))
    <!-- start page title -->
    <div class="row d-xs-none">
        <div class="col-12">
            <div class="page-title-box ">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}">{{ __("PickMap") }}</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ url('/dashboard') }}">{{ __("Dashboard") }}</a>
                        </li>
                        @if(isset($items) && !empty($items))
                            @foreach($items as $item)
                                <li class="breadcrumb-item">
                                    <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                                </li>
                            @endforeach
                        @endif
                        @if(isset($active) && !empty($active))
                            <li class="breadcrumb-item active">{{ $active }}</li>
                        @endif
                    </ol>
                </div>
                @if(isset($active) && !empty($active))
                    <h4 class="page-title d-inline-block">{{ $active }}</h4>
                    @if(isset($activeDescription) && !empty($activeDescription))
                        <span class="font-13 d-inline-block mx-1">{{$activeDescription}}</span>
                    @endif
                @endif
                @if(isset($label) && !empty($label))
                    <h4 class="page-title d-inline-block">
                        {{ $label }}
                    </h4>
                    @if(isset($labelDescription) && !empty($labelDescription))
                        <span class="font-13 d-inline-block mx-1">({{$labelDescription}})</span>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endif
