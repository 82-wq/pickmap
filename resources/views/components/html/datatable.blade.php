<div class="w-100">
    <table class="table dt-responsive table-hover nowrap w-100 table-centered table-nowrap table-striped {{ isset($class) ? $class : ''}}"
           id="{{ isset($id) ? $id : 'datatableTable' }}">
        <thead class="backgroundGray">

        <tr>
            @if(isset($columns) && !empty($columns[0]))
                @foreach($columns as $column)
                    <th class="{{ isset($column['className']) ? $column['className'] : '' }}"
                        style="{{ isset($column['style']) ? $column['style'] : '' }}">
                        {{ __($column['name']) }}
                    </th>
                @endforeach
            @endif
        </tr>
        </thead>
    </table>
</div>
@push('js')
    <script rel="script" type="text/javascript">
        let para{{ isset($table) ? $table : 'table' }} = JSON.parse('{!! isset($parameter) ? collect($parameter)->toJson(JSON_UNESCAPED_UNICODE) : "{}" !!}');
        let {{ isset($table) ? $table : 'table' }}  = $("#{{ isset($id) ? $id : 'datatableTable' }}").DataTable({
            "processing": true,
            "serverSide": true,
            "searchHighlight": true,
            "async": false,
            "pageLength": {{ isset($pageLength) ? $pageLength : 10 }},
            "ajax": {
                "url": "{{ isset($route) ? $route['url'] : '' }}",
                "dataType": "json",
                "type": "GET",
                "data": function (d) {
                    const csrf = {"_token": "<?= csrf_token() ?>"};
                    return Object.assign(d,urlParameterListObject(),csrf,para{{ isset($table) ? $table : 'table' }});
                },
            },
            "order": [[0, 'desc']],
            "stateSave": false,
            "stateDuration": 0,
            "columns": {!! collect($columns)->toJson(JSON_UNESCAPED_UNICODE) !!},
            "drawCallback": function( settings ) {
                //console.log({"seteing":settings});
                let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                if(tooltipTriggerList.length > 0){
                    let tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                        // return new bootstrap.Tooltip(tooltipTriggerEl)
                    });
                }

            },
            "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                //console.log({"nRow":nRow,"aData":aData, "iDisplayIndex" :iDisplayIndex, "iDisplayIndexFull" :iDisplayIndexFull});
                // console.log(aData);
                if (aData['deadline'] == 'normal') {
                    $('td', nRow).addClass('');
                }
                else if (aData['deadline'] == 'danger') {
                    $('td', nRow).addClass('backlground_danger');
                }
            }
        });
    </script>
@endpush
