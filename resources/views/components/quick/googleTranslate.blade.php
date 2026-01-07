<style>
    .google-translate-form div.form-group {
        margin-bottom: 0 !important;
    }
</style>
<div class="modal fade" id="googleTranslate" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="p-2 pb-3 pt-5">
                <div class="m-auto d-block">
                    <img src="{{ asset('assets/panel/images/brands/Google-Translate-Logo2.png') }}" alt="google" class="d-block m-auto mb-1 mt-1 pl-2" width="300px">
                    <form action="#" method="get" class="google-translate-form" id="google-translate-form" style="padding: 20px;" target="_blank">
                        <div class="row">
                            <div class="col-sm-6">
                                @component('components.form.select',[
                                    'name' => 'from_lang',
                                    'label' => 'From language',
                                    'required' => 'required',
                                    'class' => 'language_id',
                                    'attributes' => 'onchange=changeLang("from"); ',
                                ])@endcomponent
                                @component('components.form.textarea',[
                                    'name' => 'from_text',
                                    'id' => 'from_text',
                                    'attributes' => 'rows=10 onkeyup=typeGoogleTranslate("from",this.value); '
                                ])@endcomponent
                            </div>
                            <div class="col-sm-6">
                                @component('components.form.select',[
                                    'name' => 'to_lang',
                                    'id' => 'to_lang',
                                    'label' => 'To language',
                                    'class' => 'language_id',
                                    'required' => 'required',
                                    'attributes' => 'onchange=changeLang("to"); '
                                ])@endcomponent
                                @component('components.form.textarea',[
                                   'name' => 'to_text',
                                   'id' => 'to_text',
                                   'attributes' => 'rows=10 onkeyup=typeGoogleTranslate("to",this.value); '
                               ])@endcomponent
                            </div>
                        </div>
                        <div class="row" id="result_translate" style="height: 15px"></div>
                    </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    var result_translate = document.getElementById('result_translate');

    function changeLang(type) {
        if (type === 'from') {
            GoogleTranslateForm(
                document.getElementById('to_text').value,
                document.getElementById('to_lang').value,
                document.getElementById('from_lang').value,
                'from_text');

        } else if (type === 'to') {
            GoogleTranslateForm(
                document.getElementById('from_text').value,
                document.getElementById('from_lang').value,
                document.getElementById('to_lang').value,
                'to_text');
        } else {
            console.log('error');
        }

    }

    function typeGoogleTranslate(type, text) {
        if (type === 'from') {
            GoogleTranslateForm(text, document.getElementById('from_lang').value, document.getElementById('to_lang').value, "to_text");
        } else if (type === 'to') {
            GoogleTranslateForm(text, document.getElementById('to_lang').value, document.getElementById('from_lang').value, "from_text");
        } else {
            console.log('error');
        }
    }


    function GoogleTranslateForm(text, from, to, id) {
        if(text == null) {
            return false;
        }
        delayToRun(function () {
            result_translate.innerHTML = '<div class="d-flex align-items-center"><div class="spinner-border text-danger m-2" style="width: 15px;height: 15px;" role="status"></div><span>Loading ...</span></div>';
            var data = 'text=' + text + '&from=' + from.toLowerCase() + '&to=' + to.toLowerCase();
            ajaxSender('{{ url('/api/micro-service/translate') }}', 'post', 'post', data, function (res) {
                result_translate.innerHTML = '<span></span>';
                document.getElementById(id).value = res.data.translateText;
            });

        }, 300);
    }


</script>