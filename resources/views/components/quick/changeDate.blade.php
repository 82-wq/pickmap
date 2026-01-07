<style>
    .google-translate-form div.form-group {
        margin-bottom: 0 !important;
    }
</style>
<div class="modal fade" id="changeDate" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="p-2 pb-3 pt-5">
                <div class="m-auto d-block">
                    <img src="{{ asset('assets/panel/images/brands/calender2.png') }}" alt="google" class="d-block m-auto mb-1 mt-1 pl-2" width="100px">
                    <form action="#" method="get" class="google-translate-form" id="google-translate-form" style="padding: 20px;" target="_blank">
                        <div class="row">
                            <div class="col-sm-6">
                                @component('components.form.input',[
                                    'name' => 'from_text',
                                    'id' => 'from_text',
                                    'label' => 'Miladi To Shamsi',
                                    'placeholder' => '1995/12/20',
                                    'class' => 'ltr',
                                    'attributes' => 'rows=10 onkeyup=changeDate("jalali",this.value); '
                                ])@endcomponent
                                <h3 id="JALALI" class="text-center mt-2"></h3>
                            </div>
                            <div class="col-sm-6">
                                @component('components.form.input',[
                                    'name' => 'from_text',
                                    'id' => 'from_text',
                                    'label' => 'Shamsi To Miladi',
                                    'placeholder' => '1374/12/20',
                                    'class' => 'ltr',
                                    'attributes' => 'rows=10 onkeyup=changeDate("miladi",this.value); '
                                ])@endcomponent
                                <h3 id="MILADI" class="text-center mt-2"></h3>
                            </div>
                            <div class="col-sm-12">
                                <h3 id="diffDate" class="text-center mt-2 " style="    background-color: #f1f1f1 !important;padding: 11px;border-radius: 35px;">😁 Give a date and take delivery of the body</h3>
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
<script src="{{ asset('assets/panel/libs/persiandate/persiandate.umd.min.js') }}"></script>
<script>

    var result_translate = document.getElementById('result_translate');

    function changeDate(type, text) {
        if (text.trim().length === 10) {
            if (type === 'jalali') {
                let jalali = new Date(text).toLocaleDateString('fa-IR');
                // var years = new Date(new Date() - new Date(text)).getFullYear() - 1970;
                $("#diffDate").html(dateDiff(new Date(), new Date(text)));
                $("#JALALI").html(jalali);
            } else {
                let p = new PersianDate();
                let miladi = p.calendar('g').fromJalali(text).toString(); // 2021/03/21
                $("#diffDate").html(dateDiff(new Date(), new Date(miladi)));
                $("#MILADI").html(miladi);
            }
        }
        else{
            $("#diffDate").html("😁 Give a date and take delivery of the body");
            $("#JALALI").html("");
            $("#MILADI").html("");
        }
    }

    function dateDiff(startingDate, endingDate) {
        let startDate = new Date(new Date(startingDate).toISOString().substr(0, 10));
        if (!endingDate) {
            endingDate = new Date().toISOString().substr(0, 10); // need date in YYYY-MM-DD format
        }
        let endDate = new Date(endingDate);
        if (startDate > endDate) {
            const swap = startDate;
            startDate = endDate;
            endDate = swap;
        }
        const startYear = startDate.getFullYear();
        const february = (startYear % 4 === 0 && startYear % 100 !== 0) || startYear % 400 === 0 ? 29 : 28;
        const daysInMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

        let yearDiff = endDate.getFullYear() - startYear;
        let monthDiff = endDate.getMonth() - startDate.getMonth();
        if (monthDiff < 0) {
            yearDiff--;
            monthDiff += 12;
        }
        let dayDiff = endDate.getDate() - startDate.getDate();
        if (dayDiff < 0) {
            if (monthDiff > 0) {
                monthDiff--;
            } else {
                yearDiff--;
                monthDiff = 11;
            }
            dayDiff += daysInMonth[startDate.getMonth()];
        }

        return yearDiff + 'Y ' + monthDiff + 'M ' + dayDiff + 'D';
    }

</script>
