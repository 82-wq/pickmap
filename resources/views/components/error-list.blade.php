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
    <select id="{{ $id }}" name="errorList[]" multiple="multiple" {{ $attributes->merge(['class' => 'multi-select w-50 multi_select_error']) }}>
        @foreach($errorList as $error)
            <option value="{{ $error->id }}">{{ $error->full_name }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'errorList'])
</div>


@push('css')
    {{--    <link rel="stylesheet" href="{{ asset('assets/panel/libs/jquery-quicksearch/multi-select.css') }}">--}}
    {{--        <link rel="stylesheet" href="{{ asset('assets/panel/libs/jquery-multi-select/css/multi-select.css') }}">--}}
@endpush

@push('js')

    <script src="{{asset('assets/panel/libs/jquery-quicksearch/jquery.quicksearch.min.js')}}"></script>
    <script>
        $(".multi_select_error").multiSelect({
            selectableHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='{{ __("Search") }} ...'>",
            selectionHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='{{ __("Search") }} ... '>",
            afterInit: function (ms) {
                var that = this,
                    $selectableSearch = that.$selectableUl.prev(),
                    $selectionSearch = that.$selectionUl.prev(),
                    selectableSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selectable:not(.ms-selected)',
                    selectionSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selection.ms-selected';

                that.qs1 = $selectableSearch.quicksearch(selectableSearchString)
                    .on('keydown', function (e) {
                        if (e.which === 40) {
                            that.$selectableUl.focus();
                            return false;
                        }
                    });

                that.qs2 = $selectionSearch.quicksearch(selectionSearchString)
                    .on('keydown', function (e) {
                        if (e.which == 40) {
                            that.$selectionUl.focus();
                            return false;
                        }
                    });
            },
            afterSelect: function () {
                this.qs1.cache();
                this.qs2.cache();
            },
            afterDeselect: function () {
                this.qs1.cache();
                this.qs2.cache();
            },
        });

        function appendErrorMultiSelect(id = "{{ $id }}") {
            ajaxSender('{{ route('errors.list') }}?sort=DESC&limit=1', 'get', 'get', '', function (response) {
                const data = response.data[0];
                $("select.multi_select_error").multiSelect('addOption', {
                    value: data.id,
                    text: data.full_name,
                    index: 0,
                    nested: null
                });
                $("select.multi_select_error").append('<option value="'+data.id+'">'+ data.full_name + '</option>');
            });
        }

        function refreshErrorMultiSelect() {
            $("select.multi_select_error").multiSelect('refresh');
        }
        function unselectErrorMultiSelect() {
            $("select.multi_select_error").multiSelect('deselect_all');
        }
    </script>
@endpush