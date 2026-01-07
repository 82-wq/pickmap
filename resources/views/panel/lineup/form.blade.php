@extends(panelBladeType(), ["page_title"=> (isset($lineup) ? __("Edit Lineup") : __("Create New Lineup"))])

@push('css')
    <link href="{{asset('assets/panel/libs/mohithg-switchery/mohithg-switchery.min.css')}}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
    		'active'=> (isset($lineup) ? __("Edit Lineup") : __("Create New Lineup")) ,
    		'items' => [
    			['title'=>__('Lineup'),'url'=>route('lineups.index')]
    		],
    	])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ isset($lineup) ? route('lineups.update', ['lineup'=>$lineup->id]) : route('lineups.store') }}"
                              method="post"
                              id="quickForm"
                              enctype="multipart/form-data">
                            @csrf
                            @if(isset($lineup))
                                @method('PATCH')
{{--                                <input type="hidden" name="id" id="id" value="{{ $lineup->id}}">--}}
                            @else
                                @method('POST')
                            @endif
                            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <x-category-list filter="{{ False }}" table="lineups" selected="{{ isset($lineup) ? $lineup->category_id : NULL }}"/>
                                    </div>
                                    <div class="col-sm-3">
                                        @component('components.form.input',[
                                            'object' => isset($lineup) ? $lineup : NULL,
                                            'name' => 'name',
                                            'required' => 'required',
                                            'label'=> 'Name'
                                        ])@endcomponent
                                    </div>

                                    <div class="col-sm-3" multiple="multiple">
                                        @component('components.form.input',[
                                            'object' => isset($lineup) ? $lineup : NULL,
                                            'name'=> 'en_name',
                                            'label'=>'Name (en)',
                                            'required'=>'required'
                                            ])@endcomponent
                                    </div>
                                    <div class="col-sm-3">
                                        <x-visa-list multiple="{{ TRUE }}"  isArraySelect="{{ TRUE }}" :selected="isset($lineup) ? $lineup->visas->pluck('id')->toArray() : []"/>
                                    </div>
                                    <div class="col-sm-3">
                                        <br>     <span class="mx-2">{{ __("Is send alert?") }}</span>
                                        <input type="checkbox" name="is_send_alert"
                                               data-render="switchery"
                                               data-theme="blue"
                                               {{ isset($lineup) && $lineup->is_send_alert == 1 ? 'checked' : '' }}
                                               class="js-switch text-right"   />

                                    </div>
                                    <div class="col-sm-3 isSendAlert {{ isset($lineup) && $lineup->is_send_alert == 1 ? '' : 'd-none' }}">
                                        @component('components.form.select',[
                                            'items' => [''=>'No one',1 => 1,2=>2,3=>3,4=>4,5=>5,6=>6,7=>7,8=>8,9=>9],
                                            'itemsKeyValue' =>true,
                                            'type'=> 'number',
                                            'name'=> 'max_month',
                                            'selected'=> isset($lineup) ? $lineup->max_month : null,
                                            'label'=> 'Repeat',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-3 isSendAlert {{ isset($lineup) && $lineup->is_send_alert == 1 ? '' : 'd-none' }}">
                                        @component('components.form.select',[
                                            'items' => ['' => 'No one',1 => __("After important date"),-1 => __("Before important date")],
                                            'itemsKeyValue' =>true,
                                            'type'=> 'number',
                                            'name'=> 'period_month',
                                             'selected'=> isset($lineup) ? $lineup->period_month : null,
                                            'label'=> 'Time to send a reminder',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-3 isSendAlert {{ isset($lineup) && $lineup->is_send_alert == 1 ? '' : 'd-none' }}">
                                        @component('components.form.input',[
                                            'object' => isset($lineup) ? $lineup : NULL,
                                            'name'=> 'title',
                                            'label'=> 'Title',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-sm-12 isSendAlert {{ isset($lineup) && $lineup->is_send_alert == 1 ? '' : 'd-none' }}">
                                        @component('components.form.textarea',[
                                            'object' => isset($lineup) ? $lineup : NULL,
                                            'name'=> 'text',
                                            'label'=> 'Text',
                                            'attributes' => 'rows=4 '
                                        ])@endcomponent
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 d-flex justify-content-between">
                                        <button type="submit" class="btn btn-success">{{ __("Save and update") }}</button>
                                        @include('components.form.activities',['object'=>(isset($lineup) ? $lineup : null)])
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div>

    </div>
@endsection

@push('js')
    <script src="{{asset('/assets/panel/libs/mohithg-switchery/mohithg-switchery.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            handleSwitcheryElements();
        });
        function initSwitchery2($class, $color, $speed, $size, $secondarycolor) {
            var elems = Array.prototype.slice.call(document.querySelectorAll($class));
            elems.forEach(function(el) {
                if ($(el).data('switchery') != true) {
                    new Switchery(el,  { color: $color, speed: $speed, size: $size, secondaryColor: $secondarycolor });
                    el.onchange = function(e) {
                        if ($(this).is(':checked')) {
                            $("#"+$(this).data("id-target")).html("Afficher");
                            $(".isSendAlert").removeClass('d-none');
                        } else {
                            $("#"+$(this).data("id-target")).html("Masquer");
                            $(".isSendAlert").addClass('d-none');
                        }
                    }

                }
            });
        }
        function handleSwitcheryElements() {
            initSwitchery2('.js-switch', '#4263dd', '1s', 'normal', '#dedede');

        };
    </script>
@endpush
