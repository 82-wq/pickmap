<div class="modal fade"
     id="showUserSurveyModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content  rounded-3 overflow-hidden">
            <div class="modal-header ">
                <h5>
                    <span class="loadingModalShow d-none"><x-spinner-15px color="text-primary"/></span>
                    <span id="title"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body border-bottom border-light pt-0" id="SurveyResultListItem">

            </div>

        </div>
    </div>
</div>

@push('js')
    <script>
        let showUserSurveyModalParent = $("#showUserSurveyModal");
        $('#showUserSurveyModal').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            let URL = `/api/panel/v3/user-survey/${id}`;
            openLoading(true, 'loadingModalShow')
            ajaxSender(URL, 'get', 'get', '', function (response) {
                openLoading(false, 'loadingModalShow')
                const data = response?.data;
                const {apply_survey_result} = data;
                showUserSurveyModalParent.find("#title").html(data?.survey?.title);
                showUserSurveyModalParent.find("#SurveyResultListItem").html(generateRows(apply_survey_result));

                function generateRows(data) {
                    if (data.length == 0) return emptyList('{{__("No data available")}}')
                    let row = ``;
                    let newData = data.sort((a, b) => {
                        const positionA = a.survey_question.position;
                        const positionB = b.survey_question.position;

                        // Handle null values for position
                        if (positionA === null) {
                            return 1; // Place null values at the end
                        } else if (positionB === null) {
                            return -1;
                        }

                        return positionA - positionB;
                    });
                    newData?.map((item,key) => row += generateRow(item,key));
                    return row;
                    function generateRow(data,key) {
                        return `<div class="row border-bottom border-light py-2">
                    <div class="col-12 ms-1">
                        <h5>${key+1}- ${data?.survey_question?.title}</h5>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            ${
                                data?.survey_question_item
                                    ? generateListItems(data,data?.survey_question_item_id)
                                    : generateText(data?.question_value)
                            }
                        </div>
                    </div>
                </div>`;

                        function generateText(Text){
                            return `<div class="col-12"><textarea disabled class="disabled form-control" rows="4">${Text??''}</textarea></div>`;
                        }
                        function generateListItems(data,selected){
                            if(data?.survey_question?.question_items.length == 0) return '';
                            let row = ``;
                            data?.survey_question?.question_items.map((item) => row += generateListItem(item,selected))
                            return row;

                            function generateListItem(data,selected){
                                return ` <div class="col-md-2">
                            <div class="d-flex align-items-center gap-1">
                                <input type="radio" value="${data?.item_value}" name="${data.id}" id="${data.id}" ${data?.id == selected ? 'checked=checked' : ''}>
                                <span>${data?.item_label}</span>
                            </div>
                        </div>`;
                            }
                        }
                    }


                }
            });
        });


    </script>
@endpush
