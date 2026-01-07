<div class="modal fade" id="createEoiModal" role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4" id="createEoiModal-Body">
                <form action="#" id="createEoiModal-Form">
                    <input name="apply_id" id="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
{{--                    <input name="user_id" id="user_id" type="hidden" value="{{ request()->get('user_id')  }}">--}}
                    <input name="visa_id" id="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="id" id="id" type="hidden" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="col-md-6">
                            <x-user-with-family-select userId="{{ request()->get('user_id') }}"
                                                       :family="['partner']"/>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="job_code_id">
                                    {{ __("Code job") }}
                                    <span class="text-danger">*</span>
                                    <span class="loadingModalJobCode d-none"><x-spinner-15px color="text-primary"/></span>
                                </label>
                                <select class="select2 form-control" id="job_code_id_createEoiModal" name="job_code_id">
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <table class="table table-bordered table-responsive table-hover">
                            <thead class="bg-light">
                            <tr>
                                <th class="w-50">{{ __("State") }}</th>
                                @foreach(\App\Constants\EOIConstant::SubclassStateTerritoryEligibilityKeyValue as $key => $subclass)
                                    <th dir="ltr">{{ $subclass }}</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach(\App\Models\State::query()->where(['country_id'=>14,'flag'=>1])->select(['id','name'])->get() as $state)
                                <tr>
                                    <td class="w-50">{{ $state->name }}</td>
                                    @foreach(\App\Constants\EOIConstant::SubclassStateTerritoryEligibilityKey as $subclass)
                                        <td><input type="checkbox"
                                                   data-state_id="{{ $state->id }}"
                                                   data-subclass="{{ $subclass }}"
                                                   class="form-check stateAndSubclass"
                                                   name="{{ $state->id."_".$subclass }}"
                                                   id="{{ $state->id."_".$subclass }}"></td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                        <table class="table table-bordered table-responsive table-hover">
                            <thead class="bg-light">
                            <tr>
                                <th class="w-50"></th>
                                @foreach(\App\Constants\EOIConstant::SubclassHomeaffairsEligibilityKeyValue as $key => $subclass)
                                    <th dir="ltr">{{ $subclass }}</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            @foreach(\App\Models\State::query()->where(['country_id'=>14,'flag'=>0])->select(['id','name'])->get() as $state)
                                <tr>
                                    <td class="w-50">{{ $state->name }}</td>
                                    @foreach(\App\Constants\EOIConstant::SubclassHomeaffairsEligibilityKey as $subclass)
                                        <td><input type="checkbox"
                                                   data-state_id="{{ $state->id }}"
                                                   data-subclass="{{ $subclass }}"
                                                   class="form-check stateAndSubclass"
                                                   name="{{ $state->id."_".$subclass }}"
                                                   id="{{ $state->id."_".$subclass }}"></td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>

                    <div class="row mt-1 justify-content-start" style="text-align: left;">
                        <div>
                            <button type="button" onclick="SaveEOI(this);"
                                    class="btn btn-primary btn-block">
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
        let createEoiModalParent = $('#createEoiModal');
        $('#createEoiModal').on('shown.bs.modal', function (event) {
            document.getElementById('createEoiModal-Form').reset()
            // $("#user_id_create_eoi_modal").val('').change();
            // $("#job_code_id_createEoiModal").html('').change();
            // openLoading(false, 'loadingModalJobCode')
        });


        $("#user_id_create_eoi_modal").on("change", function (event) {
            openLoading(true, 'loadingModalJobCode')
            let value = createEoiModalParent.find("select#user_id_create_eoi_modal").val();
            let applyID = getUrlParameter('apply_id');
            let userID = getUrlParameter('user_id');
            let relation = (userID == value ? 'main_applicant' : 'partner');
            let URL = `/api/panel/v3/eoi-get-job-code?apply_id=${applyID}&relation=${relation}`
            ajaxSender(URL, 'post', 'post', '', function (res) {
                let data  = res.data;
                createEoiModalParent.find("#job_code_id_createEoiModal").html(generateRows(data??[]));
                openLoading(false, 'loadingModalJobCode')
                function generateRows(data){
                    if(data.length == 0) return '';
                    let rows = ``;
                    data.map((item) => rows += generateRow(item));
                    return rows;

                    function generateRow(data){
                        return `<option value="${data?.id}">${data?.name} (${data?.code})</option>`;
                    }
                }
            })
        });

        function SaveEOI(object) {

            let data = new FormData;
            data.append("_method", 'POST');
            data.append('_token', '{{ csrf_token() }}');
            data.append("apply_id", createEoiModalParent.find("input#apply_id").val());
            data.append("user_id", createEoiModalParent.find("select#user_id_create_eoi_modal").val());
            data.append("visa_id", createEoiModalParent.find("input#visa_id").val());
            data.append("job_code_id", createEoiModalParent.find("select#job_code_id_createEoiModal").val());

            let stateAndSubclass = createEoiModalParent.find('input.stateAndSubclass:checked');
            if (stateAndSubclass.length == 0) {
                flash('هیچ ساب کلاسی انتخاب نشده', 'error');
            } else {
                let array = [];
                // Use jQuery's each to iterate over the checked checkboxes
                stateAndSubclass.each(function () {
                    let subclass = $(this).attr('data-subclass');  // Get the data-subclass attribute
                    let state_id = $(this).attr('data-state_id');  // Get the data-state_id attribute

                    // Push the values into the array
                    array.push({
                        'subclass': subclass,
                        'state_id': state_id
                    });
                });
                data.append("list_subclass", JSON.stringify(array));
            }
            openLoading(true, 'loadingModal');
            $.ajax({
                url: `{{url('/')}}/api/panel/v3/eoi`,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    GetEOIList();
                    $("#createEoiModal").modal('hide');
                    openLoading(false, 'loadingModal');
                    $("#user_id_create_eoi_modal").val('').change().then(() => {
                        $("#job_code_id_createEoiModal").html('').change();
                    });
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        openLoading(false, 'loadingModal');
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
