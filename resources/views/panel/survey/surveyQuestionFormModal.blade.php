<div class="modal fade"
     id="surveyQuestionFormModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="surveyQuestionFormModalForm">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Question title',
                                'name' => 'title',
                                'required' => true,
                            ])@endcomponent
                        </div>
                        <div class="col-md-12 mb-3" id="questionItemsSection">
                            <div class="bg-light rounded-md overflow-hidden p-2" style="border-radius: 12px;">
                                <h5>گزینه‌ها</h5>
                                <div id="questionItemsList">

                                </div>
                                <div class="row row-form" id="questionItemsNew">
                                    <div class="col-md-5">
                                        <div class="">
                                            <label for="">
                                                عنوان
                                            </label>
                                            <input type="text" class="form-control item_label" name="item_label" id="item_label">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="">
                                            <label for="">
                                                مقدار (عددی,انگلیسی بدون فاصله)
                                            </label>
                                            <input type="text" class="form-control item_value" name="item_value" id="item_value">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-soft-primary mb-1" onclick="SaveSurveyQuestionItem(this);">
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-12">
                            <label for="is_required">
                                <input type="checkbox" name="is_required" id="is_required" value="1" style="vertical-align: middle">
                                پاسخ به سوال اجباری باشد.
                            </label>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit"
                                    onclick="saveSurveyQuestion(this);">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let surveyQuestionFormModalParent = $("#surveyQuestionFormModal");
        let loadingModal = 'loadingModal';
        let SurveyQuestionType = 'radio';
        let SurveyQuestionID = 0;
        let SurveyQuestionModal_SurveyID = 0; // ای دی نظر سنجی انتخاب شده سردسته اصلی
        let SurveyQuestionFormMode = 'STORE';

        $('#surveyQuestionFormModal').on('show.bs.modal', function (event) {
            SurveyQuestionType = $(event.relatedTarget).data('type');
            SurveyQuestionID = $(event.relatedTarget).data('id');
            SurveyQuestionModal_SurveyID = $(event.relatedTarget).data('survey-id');

            if(SurveyQuestionID == 0){
                SurveyQuestionFormMode = "STORE";
                surveyQuestionFormModalParent.find("#questionItemsSection").addClass('d-none');
            }else{
                SurveyQuestionFormMode = "UPDATE";
                if(SurveyQuestionType == 'radio'){
                    surveyQuestionFormModalParent.find("#questionItemsSection").removeClass('d-none');
                }else{
                    surveyQuestionFormModalParent.find("#questionItemsSection").addClass('d-none');
                }

                FetchQuestionData();
            }

            resetFormById('surveyQuestionFormModalForm');
        });

        function FetchQuestionData(){
            let url = `/api/panel/v3/survey-questions/${SurveyQuestionID}`;
            openLoading(true,loadingModal);
            ajaxSender(url, 'get', 'get', '', function (response) {
                openLoading(false,loadingModal);
                const {data} = response;
                surveyQuestionFormModalParent.find('input#title').val(data?.title);
                if(data?.is_required == 1){
                    surveyQuestionFormModalParent.find('input#is_required').prop('checked',true);
                }else{
                    surveyQuestionFormModalParent.find('input#is_required').prop('checked',false);

                }
                if(data.type == 'radio'){
                    surveyQuestionFormModalParent.find('#questionItemsList')
                        .html(generateRadioItemsRows(data.question_items));
                }
            });


            function generateRadioItemsRows(data){
                if(data.length == 0) return ``;
                let row = ``;
                data.map((item) => row += generateRadioItemsRow(item))
                return row;
                function generateRadioItemsRow(data){
                    return `<div class="row row-form">
 <div class="col-md-5">
                                        <div class="">
                                            <label for="">
                                                عنوان
                                            </label>
                                            <input  type="text"
                                                    class="form-control item_label"
                                                    name="item_label" id="item_label"
                                                    value="${data?.item_label}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="">
                                            <label for="">
                                                مقدار (عددی,انگلیسی بدون فاصله)
                                            </label>
                                            <input  type="text" class="form-control item_value" name="item_value" id="item_value"
                                                    value="${data?.item_value}">
                                        </div>
                                    </div>
                                    <div class="col d-flex align-items-end gap-1">
                                        <button class="btn btn-soft-primary mb-1" onclick="UpdateSurveyQuestionItem(this)" type="button" data-id="${data?.id}">
                                            <i class="fa fa-undo-alt"></i>
                                        </button>
                                        <button class="btn btn-soft-danger mb-1" onclick="DeleteSurveyQuestionItem(this)" type="button" data-id="${data?.id}">
                                            <i class="fa fa-trash-alt"></i>
                                        </button>
                                    </div>

</div>`
                }
            }
        }

        function saveSurveyQuestion(object) {
            openLoading(true,loadingModal);
            let fd = new FormData();
            fd.append('survey_id', SurveyQuestionModal_SurveyID);
            fd.append('title', surveyQuestionFormModalParent.find("input#title").val());
            fd.append('is_required', (surveyQuestionFormModalParent.find("input#is_required").is(":checked") ? 1 : 0));
            fd.append('type', SurveyQuestionType);

            fd.append('_token', "{{ csrf_token() }}");

            let URL = `{{ url('/') }}/api/panel/v3/survey-questions`;
            let Method = 'POST';
            if(SurveyQuestionFormMode == "UPDATE"){
                URL = URL + `/${SurveyQuestionID}`;
                fd.append('id', SurveyQuestionID);
                Method = 'PATCH';
            }
            fd.append('_method',Method);
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,loadingModal);
                    if(SurveyQuestionFormMode == "UPDATE") {
                        FetchQuestionData()
                    }
                    if(SurveyQuestionFormMode == "STORE") {

                        $('#surveyQuestionFormModal').modal('hide');
                    }
                    getSurveyQuestionData();
                },
                error: function (data) {
                    openLoading(false,loadingModal);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function SaveSurveyQuestionItem(object){
            let parent = $(object).closest('div.row-form');
            $(object).html('<div class="spinner-border text-light" style="width: 15px;height: 15px" role="status"><span class="visually-hidden"></span></div>');
            let fd = new FormData();
            fd.append('survey_question_id', SurveyQuestionID);
            fd.append('item_label', parent.find("input.item_label").val());
            fd.append('item_value', parent.find("input.item_value").val());
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/survey-questions-items`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(object).html('<i class="fa fa-save"></i>');
                    FetchQuestionData();
                    parent.find("input.item_label").val('')
                    parent.find("input.item_value").val('')
                },
                error: function (data) {
                    $(object).html('<i class="fa fa-save"></i>');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function UpdateSurveyQuestionItem(object){
            let parent = $(object).closest('div.row-form');
            $(object).html('<div class="spinner-border text-light" style="width: 15px;height: 15px" role="status"><span class="visually-hidden"></span></div>');
            let fd = new FormData();
            fd.append('survey_question_id', SurveyQuestionID);
            fd.append('id',$(object).attr('data-id'));
            fd.append('item_label', parent.find("input.item_label").val());
            fd.append('item_value', parent.find("input.item_value").val());
            fd.append('_method', "PUT");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/survey-questions-items/${$(object).attr('data-id')}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(object).html('<i class="fa fa-undo-alt"></i>');
                    FetchQuestionData();
                },
                error: function (data) {
                    $(object).html('<i class="fa fa-undo-alt"></i>');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteSurveyQuestionItem(object){
            let parent = $(object).closest('div.row-form');
            $(object).html('<div class="spinner-border text-light" style="width: 15px;height: 15px" role="status"><span class="visually-hidden"></span></div>');
            let URL = `/api/panel/v3/survey-questions-items/${$(object).attr('data-id')}`;
            ajaxSender(URL,'post','DELETE','',function (res){
                if(res.date) flash('حذف شد', 'success');
                FetchQuestionData();
            })
        }

    </script>
@endpush
