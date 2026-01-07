<div class="modal fade" id="successWayStepRoadMapModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <span id="modalTitle"></span>
                    <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body " id="successWayStepRoadMapModal-body">
                <div class="row">
                    <div class="col-sm-4">

                        <form id="successWayStepRoadMapModal-form" class="sticky-top">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="success_way_steps_id" id="success_way_steps_id" value="0">
                            <input type="hidden" name="id" id="id" value="0">
                            <div class="row">
                                <div class="col-md-12">
                                    @component('components.form.input',[
                                        'name' => 'name',
                                        'required' => true,
                                        'label' => 'عنوان'
                                    ])@endcomponent
                                </div>
                                <div class="col-md-12">
                                    @component('components.form.textarea',[
                                         'name' => 'description',
                                         'rows' => '4',
                                         'label' => 'توضیحات'
                                     ])@endcomponent
                                </div>
                                <div class="col-md-12">
                                    <div class="form-control">
                                        <label class="mb-1">
                                            تصویر
                                        </label>
                                        <div id="imageSection">
                                            <input type="file" name="image" id="image"
                                                   data-max-file-size="1M" data-default-file=""/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    @component('components.form.input',[
                                        'name' => 'link',
                                        'label' => 'لینک خارجی'
                                    ])@endcomponent
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button
                                        onclick="saveSuccessWayStepRoadMap()"
                                        class="btn btn-success waves-effect width-md waves-light"
                                        type="button">
                                        {{ __("Save And Update") }}
                                        <span class="loadingSaveStepRoadmap d-none"><x-spinner-15px/></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-8">
                        <div class="mb-3 block border-bottom border-light py-2 text-left">
                            <p class="">
                                RoadMap
                            </p>
                            <span class="loadingSaveStepRoadmapList d-none"><x-spinner-15px/></span>
                        </div>
                        <div id="roadmaps-list" class="">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let successWayStepRoadMapModalParent = $("#successWayStepRoadMapModal");
        let successWayStepRoadMapModalBody = $("#successWayStepRoadMapModal-body");
        let selectedSuccessWayStepQ1 = 0;

        $('#successWayStepRoadMapModal').on('show.bs.modal', function (event) {

            selectedSuccessWayStepQ1 = $(event.relatedTarget).data('id');
            successWayStepRoadMapModalParent.find('#modalTitle').html($(event.relatedTarget).data('name'))
            successWayStepRoadMapModalParent.find('input#success_way_steps_id').val(selectedSuccessWayStepQ1)
            successWayStepRoadMapModalParent.find('#id').val(0)
            successWayStepRoadMapModalParent.find("input#name").val('')
            successWayStepRoadMapModalParent.find("textarea#description").val('')
            successWayStepRoadMapModalParent.find("#image").val('').dropify();
            successWayStepRoadMapModalParent.find("input#link").val('#')
            successWayStepRoadMapModalParent.find("#imageSection").html(` <input type="file" name="image" id="image" data-max-file-size="1M" data-default-file=""/>`);
            delayToRun(function () {
                successWayStepRoadMapModalParent.find("#image").dropify();
            }, 200);

            fetchSuccessWayStepRoadMap();
        });

        function fetchSuccessWayStepRoadMap() {
            openLoading(true, 'loadingSaveStepRoadmapList');
            let url = `{{ url('/') }}/api/panel/v3/success-ways-steps-roadmap?success_way_steps_id=${selectedSuccessWayStepQ1}`;

            successWayStepRoadMapModalParent.find("#roadmaps-list").html(loadingHtml());
            ajaxSender(url, 'get', 'get', '', function (response) {
                const data = response.data;
                successWayStepRoadMapModalParent
                    .find("#roadmaps-list")
                    .html(generateRoadMapRows(data));

                $("#roadmaps-list").sortable({
                    cursor: "move",
                    opacity: 0.5,
                    update: function (event, ui) {
                        UpdateSortablePositionInRoadMap()
                    },
                });
            });
            openLoading(false, 'loadingSaveStepRoadmapList');


            function generateRoadMapRows(data) {
                if (data.length == 0) return emptyList('چیزی یافت نشد!');
                let row = ``;
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data) {
                    return `
                        <div class="bg-light border-light rounded-3 mb-3 py-3 px-3 ui-sortable position-relative"  id="${data?.id}">
 <span class="position-absolute top-1 right-1">
                                        <i class="fas fa-sort font-18 " style="    color: #d9d9d9;"></i></span>

                            <div class="row ">
                                <div class="col-sm-3">
                                    <div class="block py-2">
                                        <img src="${data?.image_url}"   class="rounded-3 d-block w-100 h-auto" alt="">
                                    </div>
                                    <div class="d-flex gap-1 justify-content-around items-center">
                                        <button type="button"
                                        data-href="/api/panel/v3/success-ways-steps-roadmap/${data?.id}"
                                        onclick="DeleteSuccessWayStepRoadMap(this)"
                                        class="btn btn-soft-danger"><i class="fa fa-trash-alt"></i></button>
                                        <button  type="button"
   onclick="EditSuccessWayStepRoadMapItem(this)"
data-item='${JSON.stringify(data)}'
class="btn btn-soft-primary">
    <i class="fa fa-pencil-alt"></i>
</button>
                                    </div>
                                </div>
                                <div class="col-sm-9">
                                    <p class="mb-2 block">${data?.name}</p>
                                    <div class="text-secondary mb-2">${data?.description}</div>
                                    <div class="text-secondary">
<span>لیک به: </span>
<a href="${data?.link}">${data?.link.slice(0, 50) + '...'}</a>
</div>
                                </div>
                            </div>
                        </div>
                    `;
                }
            }
        }


        function UpdateSortablePositionInRoadMap() {
            let array = [];
            let list = $("#roadmaps-list").find('div.ui-sortable');
            if (list.length > 0) {
                $.each(list, function (key, tag) {
                    let id = $(tag).attr('id');
                    let newArr = {id: id, position: key + 1};
                    array.push(newArr);
                })
            }
            let URL = `{{ url('/') }}/api/panel/v3/success-ways-steps-roadmap-sortable`;
            let para = 'obj=' + JSON.stringify(array);
            ajaxSender(URL, 'post', 'post', para, function (response) {
                fetchSuccessWayStepRoadMap()
                flash(response?.message, 'success');
            });
        }


        function saveSuccessWayStepRoadMap(object) {
            let fd = new FormData();
            let id = successWayStepRoadMapModalParent.find("input#id").val();
            let url = `{{ url('/') }}/api/panel/v3/success-ways-steps-roadmap`;
            if (id > 0) {
                fd.append('id', id);
                fd.append('_method', "PATCH");
                url = `{{ url('/') }}/api/panel/v3/success-ways-steps-roadmap/${id}`;
            } else {
                fd.append('_method', "POST");
            }
            let fileInput = successWayStepRoadMapModalParent.find("input#image").get(0);
            let file = fileInput.files[0];

            if (file) {
                fd.append('image', file);
            }

            fd.append('success_way_steps_id', successWayStepRoadMapModalParent.find("input#success_way_steps_id").val());
            fd.append('name', successWayStepRoadMapModalParent.find("input#name").val());
            fd.append('description', successWayStepRoadMapModalParent.find("textarea#description").val());
            fd.append('link', successWayStepRoadMapModalParent.find("input#link").val());
            fd.append('_token', "{{ csrf_token() }}");

            openLoading(true, 'loadingSaveStepRoadmap')
            $.ajax({
                url: url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSaveStepRoadmap')
                    successWayStepRoadMapModalParent.find('#id').val(0)
                    successWayStepRoadMapModalParent.find("input#name").val('')
                    successWayStepRoadMapModalParent.find("textarea#description").val('')
                    successWayStepRoadMapModalParent.find("input#image").val('')
                    successWayStepRoadMapModalParent.find("input#link").val('#')

                    successWayStepRoadMapModalParent.find("#imageSection").html(` <input type="file" name="image" id="image" data-max-file-size="1M" data-default-file=""/>`);
                    delayToRun(function () {
                        successWayStepRoadMapModalParent.find("#image").dropify();
                        $('#image').dropify();
                    }, 200);

                    fetchSuccessWayStepRoadMap();
                },
                error: function (data) {
                    openLoading(false, 'loadingSaveStepRoadmap')
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function EditSuccessWayStepRoadMapItem(object) {
            let data = JSON.parse($(object).attr('data-item'));

            console.log(data)

            successWayStepRoadMapModalParent.find('#id').val(data?.id)
            successWayStepRoadMapModalParent.find("input#name").val(data?.name)
            successWayStepRoadMapModalParent.find("textarea#description").val(data?.description)
            successWayStepRoadMapModalParent.find("input#image").val(data?.image)
            successWayStepRoadMapModalParent.find("input#link").val(data?.link)

            successWayStepRoadMapModalParent.find("#imageSection").html(` <input type="file" name="image" id="image" data-max-file-size="1M" data-default-file="${data.image_url}"/>`);
            delayToRun(function () {
                successWayStepRoadMapModalParent.find("#image").dropify();
                $('#image').dropify();
            }, 200);

        }

        function DeleteSuccessWayStepRoadMap(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = $(object).attr('data-href');
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                $(object).closest('div.ui-sortable').remove();
                            });
                        }
                    },
                    cancel: {
                        btnClass: 'btn-light',
                        text: '{{ __("No") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
