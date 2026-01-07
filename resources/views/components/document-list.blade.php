<div class="row mb-3">
    <div class="col-12 " dir="auto">
        {{--        @component('components.form.select',[--}}
        {{--            "items" => ['1','2','3'],--}}
        {{--             "label" => "Choose category",--}}
        {{--             "name" => "categoryListForMedia",--}}
        {{--             "id" => "categoryListForMedia",--}}
        {{--        ])@endcomponent--}}
        <x-category-list table="documents" filter="{{TRUE}}" id="categoryListForMedia"/>
    </div>
</div>

<div class="row" dir="ltr">
    <div class="col-sm-6">
        <p class="text-center">
            {{ __("All Items") }}
        </p>
    </div>
    <div class="col-sm-6">
        <p class="text-center">
            {{ __("Selected") }}
        </p>
    </div>
</div>
<div class="form-group">
    <label for="{{ $id }}"></label>
    <select id="{{ $id }}" name="documentList[]" multiple="multiple" {{ $attributes->merge(['class' => 'multi-select w-50']) }}>
        @foreach($documentList as $document)
            <option value="{{ $document->id }}" @if($document->media != null) selected @endif>{{ $document->full_name }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'documentList'])
</div>


@push('js')
    <script src="{{ asset('assets/panel/libs/jquery-quicksearch/jquery.quicksearch.min.js') }}"></script>
    <script>

        $("#categoryListForMedia").on('change', function () {
            let SelectedValue = $(this).val();
            let fullUrl = "{{ route('documents.list') }}?category_id=" + SelectedValue;
            let multiSelectList = "#{{ $id }}";
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                // console.log(data)
                var array = [];
                var arrayID = [];
                let row = '';
                $(multiSelectList + ' option:selected').each(function () {
                    array.push({id:parseInt($(this).val()),text:$(this).text(),selected:true});
                    arrayID.push(parseInt($(this).val()));
                });

                //empty list
                $(multiSelectList + " option").remove();

                $.each(data, function (key, value) {
                    // arrayID.push(parseInt(value.id))
                    let check = 0;
                    $.each(array, function (key2, value2) {
                        if(parseInt(value.id) == parseInt(value2.id)){
                            check = 1;
                        }
                    })
                    if(check == 0) {
                        array.push({id:parseInt(value.id),text:value.full_name,selected:false});
                    }
                });
                //
                array = removeDuplicates(array)
                // console.log(array)
                $.each(array, function (key, value) {
                    console.log(value)
                    row += '<option value="' + value.id + '"' + (value.selected ? "selected=selected" : "") +'>' + value.text + '</option>';
                })

                //add to list
                $(multiSelectList).html(row);
                // add selected
                $(multiSelectList).val(arrayID).change();
                // reload
                $(multiSelectList).multiSelect("refresh");

                function removeDuplicates(arr) {
                    return arr.filter((item, index) => arr.indexOf(item) == index);
                }

            });
        });

        jQuery(document).ready(function () {
            $("#{{ $id }}").multiSelect({
                selectableHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='Search ...'>",
                selectionHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='Search ... '>",
                afterInit: function (e) {
                    var t = this,
                        a = t.$selectableUl.prev(),
                        n = t.$selectionUl.prev(),
                        s = "#" + t.$container.attr("id") + " .ms-elem-selectable:not(.ms-selected)",
                        r = "#" + t.$container.attr("id") + " .ms-elem-selection.ms-selected";
                    t.qs1 = a.quicksearch(s).on("keydown", function (e) {
                        if (40 === e.which) return t.$selectableUl.focus(), !1
                    }), t.qs2 = n.quicksearch(r).on("keydown", function (e) {
                        if (40 === e.which) return t.$selectionUl.focus(), !1
                    })
                },
                afterSelect: function () {
                    this.qs1.cache(), this.qs2.cache()
                },
                afterDeselect: function () {
                    this.qs1.cache(), this.qs2.cache()
                }
            });
        });

    </script>
@endpush