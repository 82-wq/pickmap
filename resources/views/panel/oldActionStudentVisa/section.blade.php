@php
    $columns = [
       ["name"=>"ID", "data"=> "id","className"=> "text-center"],
       ["name"=>"Country", "data"=> "country_id","className"=> "text-center"],
       ["name"=>"Institute", "data"=> "institute","className"=> "text-center"],
       ["name"=>"Course", "data"=> "course","className"=> "text-center"],
       ["name"=>"Application registration date", "data"=> "application_registration_date","className"=> "text-center"],
       ["name"=>"Date of receiving the result", "data"=> "date_of_receiving_the_result","className"=> "text-center"],
       ["name"=>"Action", "data"=> "action","className"=> "text-center", "bSortable" => false]
   ];
@endphp

<div class="card">
    <div class="card-body">
        @include('components.html.create_button',[
            'name'=>'old-action-student-visa',
            'modal' => true,
            'target' => 'oldActionStudentVisaModal'
        ])
        @component('components.html.datatable',['columns' => $columns,'route'=>MakeUrl('old-action-student-visa.datatable')])@endcomponent
    </div>
</div>

@include('panel.oldActionStudentVisa.oldActionStudentVisaModal')
