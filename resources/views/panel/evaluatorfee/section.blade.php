@php
    $columns = [
        ["name"=>"ID","data"=> "id", "className"=> "text-center"],
        ["name"=>"Audit agent name","data"=> 'audit_agent_id', "className"=> "text-center"],
        //["name"=>"Payment Step To Audit","data"=> 'payment_step', "className"=> "text-center"],
        ["name"=>"Payment type","data"=> 'payment_type', "className"=> "text-center"],
        ["name"=>"Price","data"=> 'price', "className"=> "text-center"],
        ["name"=>"Description","data"=> 'description', "className"=> "text-center"],
        ["name"=>"Status","data"=> 'status', "className"=> "text-center"],
        ["name"=>"Action","data"=> 'action', "className"=> "text-center", "bSortable"=> false],
    ];
@endphp

<div class="card">
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-sm-12 d-flex justify-content-between">
                <div>
                    @if(!empty($apply->audit_agent_id))
                        <div class="d-flex align-items-center">
                            <img src="{{ $apply->auditAgent->avatar_url }}"
                                 class=" align-self-center me-1 rounded-circle avatar-lg img-thumbnail"
                                 alt="profile-image"
                                 style="width: 50px;height: 50px;">
                            <span>
                                <strong style="font-size: 18px">{{ $apply->auditAgent->full_name }}</strong>
                                <br>
                                <span dir="ltr" style="font-size: 12px">
                                    {{ $apply->auditAgent->mobile }}
                                    <i class="fe-phone-call"></i>
                                </span>
                            </span>
                        </div>
                    @endif
                </div>
                <div>
                    @hasrole('superAdmin|executionAgent888|executionAgent188|accountantAgent|lawyerAgent|admin|executionAgent')
                    @if(!empty($apply->audit_agent_id))
                        @include('components.html.button',[
                            'modal' => true,
                            'target' => 'CreateEvaluatorFeeModal',
                            'btnClass'  =>  'btn-danger ',
                            'icon' => 'fe-plus',
                            'title' => 'Create new',
                        ])
                    @endif
                    @include('components.html.button',[
                        'modal' => true,
                        'target' => 'newEvaluatorFeeModal',
                        'btnClass'  =>  'btn-info ',
                        'icon' => 'fe-plus',
                        'title' => !empty($apply->auditAgent) ? 'Change agent' : 'Assign a new agent',
                    ])
                    @endhasrole
                </div>
            </div>
        </div>
        @include('panel.evaluatorfee.filter',['showUserList'=>false,'showVisaList'=>false])
        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('evaluatorfee.index')])
    </div>
</div>

@include('panel.evaluatorfee.CreateEvaluatorFeeModal')
@include('panel.evaluatorfee.showEvaluatorModal')

@can('applies.edit')
@include('panel.apply.newAuditAgentModal')
@endcan
