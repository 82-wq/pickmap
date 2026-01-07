@extends('layouts.panel.panel')

@section('title', __("FileNote"))

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    {{ __("Edit FileNote") }}
                </h4>
            </div>
        </div>
    </div>
    <div class="card card-outline card-success">
        <form action="{{ route('filenotes.update', ['filenote'=>$filenote]) }}" method="post" id="quickForm" enctype="multipart/form-data">
            @csrf
            @method('patch')
            <input type="hidden" name="id" id="id" value="{{ $filenote->id }}">
            <input type="hidden" name="redirectBack" value="{{ url()->previous() }}">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12">
                        @component('components.form.input',[
                            'object'=> isset($filenote) ? $filenote : NULL,
                            'name' => 'reservation_name',
                            'label' => 'Type Job',
                            'attributes' => 'disabled'
                        ])@endcomponent
                    </div>
                    <div class="col-md-12">
                        @component('components.form.textarea',[
                            'object'=> isset($filenote) ? $filenote : NULL,
                            'name' => 'description',
                            'label' => 'Description',
                            'attributes' => 'rows=7'
                        ])@endcomponent
                    </div>
                </div>
                <button type="submit"
                        class="btn btn-success waves-effect waves-light">
                    {{ __("Save And Update") }}
                </button>
            </div>
        </form>
    </div>

@endsection

