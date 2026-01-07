@extends(panelBladeType(), ["page_title"=> __('Survey')])


@section('content')
    <div class="container-fluid" id="SurveyShowParent">
        @component('components.html.breadcrumb',[
            'items' => [
                ['url'=>'/survey','title'=>__("Survey")]
                ],
            'active'=> $survey->title,
        ])@endcomponent
        <div class="row">
            <div class="col-md-12 card card-body ">
                <div class="d-flex  align-items-center justify-content-between mb-4 ">
                    <div class="">
                        <div class="d-flex align-items-center gap-1">
                            <h4 class="m-0" id="surveyTitle" onclick="getSurveyQuestionData()">...</h4>
                            <span class="loadingPageSurveyShow d-none"><x-spinner-15px color="text-primary"/></span>
                        </div>
                        <p class="m-0">
                            <span>{{ $survey->visa->full_name }}</span>
                            @if($survey->label)
                                <span> . </span>
                                <span>{{ $survey->label->full_name }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="">
                        <div class="d-flex justify-content-end align-items-center gap-2">

                            <a href="javascript:void(0)" class="btn btn-soft-primary d-flex align-items-center justify-content-around gap-1" data-bs-target="#surveyQuestionFormModal" data-bs-toggle="modal" data-type="radio" data-id="0" data-survey-id="{{$survey->id}}">
                                 <span>
                                    سوال چند گزینه ای
                                </span>
                                <i class="fa fa-plus"></i>
                            </a>
                            <a href="javascript:void(0)" class="btn btn-soft-primary d-flex align-items-center justify-content-around gap-1" data-bs-target="#surveyQuestionFormModal" data-bs-toggle="modal" data-type="input" data-id="0" data-survey-id="{{$survey->id}}">
                                 <span>
                                    سوال متنی
                                </span>
                                <i class="fa fa-plus"></i>
                            </a>

                        </div>
                    </div>
                </div>

                <div class="row" id="listItem"></div>
            </div>
        </div>
    </div>

    @include('panel.survey.surveyQuestionFormModal')
@endsection

@push('js')
    <script src="{{ asset('assets/panel/libs/fullcalendar/lib/jquery-ui.min.js') }}"></script>
    <script>
        let SURVEY_ID = "{{ $survey->id }}";
        let SurveyShowParent = $("#SurveyShowParent");
        let SurveyQuestionList = SurveyShowParent.find("#listItem");

        $(document).ready(function (){
            getSurveyQuestionData()
        });


        function getSurveyQuestionData(){
            let URL = `{{ url('/') }}/api/panel/v3/survey/${SURVEY_ID}`
            openLoading(true,'loadingPageSurveyShow')
            ajaxSender(URL,'get','get','',function (response){
                let {data} = response;
                SurveyShowParent.find('#surveyTitle').html(data?.title);
                SurveyQuestionList.html(generateSurveyQuestionsRows(data?.survey_questions));
                $("#listItem").sortable({
                    cursor: "move",
                    opacity: 0.5,
                    update: function( event, ui ) {
                        UpdateSortablePosition()
                    },
                });
                openLoading(false,'loadingPageSurveyShow')

                function generateSurveyQuestionsRows(data){
                    if(data.length === 0) return emptyList('{{ __("Empty") }}');
                    let row = ``;
                    data.map((item,key) => row += generateRow(item,key));
                    return row;

                    function generateRow(data,key){
                        let DELETE_URL = `{{ url('/') }}/api/panel/v3/survey-questions/${data?.id}`;
                        return `
                            <div class="col-12 border border-light rounded-md mb-2 py-2 ui-sortable" id="${data?.id}">
                                <div class="row align-items-center">
                                    <div class="col-md-10">
                                        <span><i class="fas fa-sort font-18 " style="    color: #d9d9d9;"></i></span>
                                        <span>${key+1}- </span>
                                        <span>${data?.title}</span>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="d-flex justify-content-end align-items-center gap-1">
                                            <a href="javascript:void(0)" class="btn btn-soft-primary" data-bs-target="#surveyQuestionFormModal" data-bs-toggle="modal" data-type="${data?.type}" data-id="${data?.id}" data-survey-id="${data?.survey_id}"><i class="fa fa-pencil-alt"></i></a>
                                            <a href="javascript:void(0)" class="btn btn-soft-danger" onclick="DeleteSurveyQuestion(this);" data-href="${DELETE_URL}" data-type="${data?.type}" data-id="${data?.id}"><i class="fa fa-trash-alt"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `
                    }
                }
            })
        }


        function UpdateSortablePosition(){
            let array = [];
            let list = $("#listItem").find('div.ui-sortable');
            if(list.length > 0){
                $.each(list, function (key,tag){
                    let id = $(tag).attr('id');
                    let newArr = {id:id,position:key+1};
                    array.push(newArr);
                })
            }
            console.log(array);
            let URL = `{{ url('/') }}/api/panel/v3/survey-questions-sortable`;
            let para = 'obj='+JSON.stringify(array);
            ajaxSender(URL,'post','post',para,function (response){
                getSurveyQuestionData()
                flash(response?.message, 'success');
            });
        }
        function DeleteSurveyQuestion(object) {
            let url = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Are you sure to delete this item?") }}',
                content: '',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                getSurveyQuestionData()
                            });
                        }
                    },
                    cancel: {
                        title: '{{ __("Cancel") }}',
                        text: '{{ __("Cancel") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
