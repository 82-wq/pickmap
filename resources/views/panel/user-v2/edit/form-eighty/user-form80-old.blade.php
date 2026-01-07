@push('css')
    <style>
        .direction-ltr {
            direction: ltr;
        }

        .blue-text {
            color: #294DB6;
        }

        .border-buttom {
            border-bottom: 1px solid #b6bdc136 !important;
        }

        .active-badge {
            background: #294DB6;
            color: white;
            padding : 4px 9px;
        }

        .inactive-badge {
            background: #F5F6F8;
            color: #294DB6;
            padding : 4px 9px;
        }
        .overflow-scroll {
            overflow: scroll;
        }

        .min-width-260px {
            min-width: 260px;
        }

        .answer table thead th:first-letter {
            text-transform: uppercase;
        }
    </style>
@endpush

<div class="card" id="UserForm80">
    <div class="card-body">
        <div class="row mb-3 px-0" dir="ltr" id="form80Body"></div>
    </div>
</div>


@push('js')
    <script>
        let UserForm80Parent = $("#UserForm80");
        let form80Body = $("#form80Body");
        $(document).ready(function () {
            getFormEightyData();
        });

        function getFormEightyData(){
            let formSubmitUrl = '{{ url('/') }}/api/panel/v1/user/' + UserId+'/form-80';
            openLoading(true);
            $.ajax({
                url: formSubmitUrl,
                type: 'get',
                contentType: false,
                processData: false,
                success: function (response) {
                    form80Body.html(makeFormEightyHtml(response.data));
                    openLoading(false);
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
            function makeFormEightyHtml(formEightyData = {})
            {
                let html = '';
                for (const partTitle in formEightyData)
                {
                    const part = formEightyData[partTitle];
                    html += `
                <div class="border rounded-3 my-5 p-2 position-relative">
            <div class="position-absolute right-0 bg-white p-2 fs-4 fw-bold blue-text" style="z-index: 1;top:-30px;width:auto;display: inline-block">
                ${partTitle}
            </div>
            <div class="col-12 mt-2 pt-2">
                `;

                    for (const question in part)
                    {
                        var answer = part[question];
                        html += `<div class="align-items-center row border-buttom p-3">`;

                        if (typeof answer != 'object')
                        {
                            html += `<div class="question col-5">
                            ${question} :
                        </div>`;
                        }

                        if (typeof answer == "boolean" || answer == null || answer == 'Nothing')
                        {
                            html += `<div class="col-sm-5 col-md-3">
                                    <span class="${(answer && answer != 'Nothing') ? 'active-badge' : 'inactive-badge' } rounded">${answer}</span>
                                </div>`;
                        }
                        else if(typeof answer == 'object')
                        {
                            html  += `
                        <div class="font-weight-bold answer overflow-scroll col-12">
                            <table class="table">`;

                            // colmns
                            html += '<thead><tr>';
                            for (const answerKeyValue in answer[0])
                            {
                                if (! isUnused(answerKeyValue))
                                {
                                    html += `<th scope="col" ${isLongCol(answerKeyValue) ? '' : '' } >${answerKeyValue.replaceAll('_',' ')}</th>`;
                                }
                            }
                            html += '</tr></thead>';

                            // values
                            if (answer.length > 0)
                            {
                                html += '<tbody>' ;
                                for (const answerDetail of answer)
                                {
                                    html += '<tr>';
                                    for (const answerKeyValue in answerDetail)
                                    {
                                        if (! isUnused(answerKeyValue))
                                        {
                                            value = answerDetail[answerKeyValue];
                                            min_width_260px = (typeof value == 'string' &&  value.length > 90 ) ? 'min-width-260px' : '';
                                            html += `<td class='${ min_width_260px }' >${valueResolver(value)}</td>`;
                                        }

                                    }
                                    html += '</tr>';
                                }
                                html += '</tbody>' ;
                            }

                            html += `</table></div>`;
                        }
                        else
                        {
                            html  += `<div class="font-weight-bold answer col-sm-5 col-md-3 ">
                                    <b>
                                        ${answer}
                                    </b>
                                </div>`;
                        }


                        html += `</div>`;
                    }


                    html += `
                </div>
            </div>`;
                }

                return html;
            }

            // when a value of column has object data
            const USED_COLUMNS   = ['name','full_name'];

            const UNUSED_COLUMNS = ['full_relation','user_draft_status','code_description','code','user_draft_reject_note','user_id','reject_note','country_id','state_id','city_id','from_date','to_date'];

            const LONG_COL       = ['address'];

            function isUnused(columnName)
            {
                result = UNUSED_COLUMNS.find(item => item == columnName);
                return result != undefined;
            }

            function isLongCol(columnName)
            {
                result = LONG_COL.find(item => item == columnName);
                return result != undefined;
            }

            function valueResolver(value,needToShowFromObject = USED_COLUMNS)
            {
                result = [];
                if (typeof value == 'object')
                {
                    for (const key in value)
                    {
                        isSkiped = needToShowFromObject.find(skipValue => skipValue == key );
                        if (isSkiped == undefined)
                        {
                            continue;
                        }

                        const element = value[key];
                        result.push(element);
                    }
                }
                else
                {
                    result.push(value);
                }

                return result.join(' / ');
            }

        }
    </script>
@endpush
