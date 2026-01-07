<div class="modal fade" id="criticsAndSuggestionsShowModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="criticsAndSuggestionsShowModal-parent">
            <div class="w-100 px-2 py-2">
                <div class="d-flex justify-content-between">
                    <h4>{{ __("Details") }}</h4>
                </div>
            </div>
            <hr class="my-1">
            <div class="modal-body">
                <div class="criticsAndSuggestionsShowModal-body">
                    <form action="#" method="post">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="id" id="id">
                        <div class="row">
                            <div class="col-9">
                                @component('components.form.input',[
                                    'name' => 'user_id',
                                    'label'=>'User',
                                    'attributes' => 'disabled=disabled '
                                ])@endcomponent
                            </div>
                            <div class="col-3">
                                @component('components.form.input',[
                                    'name' => 'created_at',
                                    'label'=>'Postage date',
                                    'attributes' => 'disabled=disabled '
                                ])@endcomponent
                            </div>
                            <div class="col-6">
                                @component('components.form.input',[
                                    'name' => 'apply_id',
                                    'label'=>'Visa name',
                                    'attributes' => 'disabled=disabled '
                                ])@endcomponent
                            </div>
                            <div class="col-6">
                                @component('components.form.input',[
                                    'name' => 'operator_id',
                                    'label'=>'The relevant operator',
                                    'attributes' => 'disabled=disabled '
                                ])@endcomponent
                            </div>
                            <div class="col-12 ">
                                @component('components.form.textarea',[
                                    'name' => 'content',
                                    'label'=>'Content',
                                    'attributes' => 'disabled=disabled rows=8',
                                    'class' => 'line-height-textarea'
                                ])@endcomponent
                            </div>
                            <div class="col-12 mb-3">
                                <button type="button" id="btnCopyClipboard" class="btn btn-soft-primary" data-content='123' onclick="navigator.clipboard.writeText($(this).attr('data-content'));$(`#btnCopyClipboardSpan`).html(`کپی شد`)">
                                    کپی محتوا
                                </button>
                                <span id="btnCopyClipboardSpan"></span>

                                <button type="button"
                                        class="btn btn-light"
                                        data-bs-dismiss="modal">
                                    بستن
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 appliesList"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let criticsAndSuggestionsSelectedID = 0;
        $('#criticsAndSuggestionsShowModal').on('show.bs.modal', function (event) {
            criticsAndSuggestionsSelectedID =  $("#criticsAndSuggestionsShowModal").find("input#id").val();
            criticsAndSuggestionsFetchData();
            $(`#btnCopyClipboardSpan`).html('');
        });

        function criticsAndSuggestionsFetchData(){
            let parent = $('#criticsAndSuggestionsShowModal').find(".criticsAndSuggestionsShowModal-body");
            let url = '/critics-and-suggestions/'+criticsAndSuggestionsSelectedID
            ajaxSender(url, 'get', 'get', '', function (res) {
                let data = res.data;
                $(parent).find('input#user_id').val(data.user.full_name);
                $(parent).find('input#apply_id').val(data?.apply?.visa?.full_name??'');
                $(parent).find('input#operator_id').val(data?.operator?.full_name??'');
                $(parent).find('textarea#content').val(data.content??'');
                $(parent).find('input#created_at').val(data.show_created_at_time??'');
                $(parent).find('.appliesList').html(generateAppliesList(data?.user.applies??[]));
                $("#criticsAndSuggestionsTable").DataTable().ajax.reload();

                $(parent).find("#btnCopyClipboard").attr("data-content",generateContent(data));

                function generateContent(data){
                    let row = ``;
                    row += (data.user.full_name??'') + ` (${data.user.national_code??'---'})` + "\t\n\n";
                    row += ApplyTitle(data?.user.applies??[]) + "\n";
                    if(data?.apply?.visa?.full_name != null){
                        row += 'ارسال پیام برای ویزای ' + data?.apply?.visa?.full_name + ' - ' + data?.operator?.full_name + "\n\n";
                        let link = `{{ url('/') }}/applies/${data?.apply?.id}?section=filenote&visa_id=${data?.apply?.visa_id}&user_id=${data?.user?.id}&apply_id=${data?.apply?.id}`
                        row += ''+ link + "\n\n";
                    }

                    row += "تاریخ: " + data.show_created_at_time??'' + "\n\n";
                    row += `\n\n`+data.content.replaceAll(/<\/?[^>]+(>|$)/gi, "");
                    return row;
                    function ApplyTitle(data){
                        if(data.length == 0){
                            return '';
                        }

                        let row = `\n`
                        data.map((item,key) => row += generateRow(item,key,data.length));
                        return row;
                        function  generateRow(data,key,length){
                            return data?.visa?.full_name + (key+1 != length ? ' - ' : "");
                        }
                    }
                }
                function generateAppliesList(data){
                    if(data.length == 0){
                        return '';
                    }
                    let row = `<div class="mb-2"><label for="content" title="" class="">{{ __("User files") }}</label></div>`
                    row += `<ul>`;
                    data.map((item) => row += generateRow(item));
                    row += `</ul>`;
                    return row;

                    function  generateRow(data){
                        let url = "{{ url('/applies') }}/"+`${data.id}?apply_id=${data.id}&visa_id=${data.visa_id}&user_id=${data.user_id}`;
                        return `<li><a href="${url}" class="d-block mb-2" target="_blank">${data?.visa?.full_name}</a></li>`;
                    }
                }
            });
        }
    </script>
@endpush
