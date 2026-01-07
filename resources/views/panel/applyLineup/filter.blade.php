<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="row">
            <div class="col-md-9">
                @component('components.form.select',[
                    'items' => [],
                    'id' => 'categoryId',
                    'placeholder' => 'Please choose',
                    'name' => 'category_id',
                    'select2' => true,
                    'label' => 'Installment Type',
                    'required' => 'required',
                    'class' => 'text-left urlAddParameter'
                ])@endcomponent
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('applylineups','applyLineup') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>

@push('js')
    <script>
        $(document).ready(function () {
            LineupCategoryList()
        })

        // lineups Category List
        function LineupCategoryList() {
            let urlParams = new URLSearchParams(window.location.search);
            let visa_id = urlParams.has('visa_id') ? urlParams.get('visa_id') : null;
            let category_id = urlParams.has('category_id') ? urlParams.get('category_id') : null;
            let LineupCategoryListUrl = '/api/panel/v1/categories?model_name=lineups&category=visa&visa_id=' + visa_id;
            ajaxSender(LineupCategoryListUrl, 'get', 'get', '', function (res) {
                let newOptions = []
                let newOption = [];
                $.each(res.data, function (key, value) {
                    if(value.id === parseInt(category_id)) {
                        newOption = new Option(value.name, value.id, true, true);
                    } else {
                        newOption = new Option(value.name, value.id);
                    }
                    newOptions.push(newOption)
                });

                // Append it to the select
                $('#categoryId').append(newOptions).trigger();
            });
        }
    </script>
@endpush
