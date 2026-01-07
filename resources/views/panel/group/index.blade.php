@extends(panelBladeType(), ["page_title"=> __('Groups')])

@php
    $columns = [
        ["name"=>"ID", "data"=> "id", "className"=> "text-center"],
        //["name"=>"Image", "data"=> "image", "className"=> "text-center max-width-100"],
        ["name"=>"Name", "data"=> "name", "className"=> "text-center"],
        ["name"=>"English name", "data"=> "en_name", "className"=> "text-center"],
        ["name"=>"Visa", "data"=> 'visas', "className"=> "text-center max-width-150", "bSortable"=> false],
        ["name"=>"Action", "data"=> 'action', "className"=> "text-center max-width-100", "bSortable"=> false],
        //["name"=>"Action2", "defaultContent" => "<button onclick='edititem();'>Edit</button>"],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Groups') ,
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('components.html.create_button',[
                           'name'=>'groups',
                           'modal' => true,
                           'target' => 'formGroupModal'
                        ])
                        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('groups.index')])@endcomponent
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.group.formGroupModal')
@endsection


@push('js')
    <script>
        // function edititem() {
        //     $('#datatableTable tr').click(function(e) {
        //         e.stopPropagation();
        //         var $this = $(this);
        //         var trid = $this.closest('tr').attr('id');
        //         console.log(trid);
        //         var x = 0, y = 0; // default values
        //         x = window.screenX +5;
        //         y = window.screenY +275;
        //         window.open('../DataTables/editlibrary.php?id='+trid,'editlibrary','toolbar=0,scrollbars=1,height=600,width=800,resizable=1,left='+x+',screenX='+x+',top='+y+',screenY='+y);
        //     });
        // }

        function deleteitem() {
            alert('delete');
        }
    </script>
    @endpush
