<script src="{{ asset('vendor/jquery/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('vendor/circle-chart/circleChart.min.js') }}"></script>
<script src="{{ asset('vendor/mustache/mustache.min.js') }}"></script>
<script src="{{ asset('assets/js/webapi.js') }}"></script>

<script>
    var circleList = [].slice.call(document.getElementsByClassName('circle-chart'))
    var list = circleList.map(function (item) {
        var chart = $(item);
        var value = chart.attr('data-chart-value') !== 'null' ? chart.attr('data-chart-value') : 0;
        chart.circleChart({
            backgroundColor: '#eee',
            color: '#ef0a6a',
            value: (100 * value) / chart.attr('data-chart-max'),
            size: 60,
            widthRatio: 0.12,
            redraw: false,
            startAngle: 75,
            text: value,
            textSize: '22px',
            textWeight: 'bold'
        });
    })
</script>
<script>
    function navAction(action) {
        if(action == 'open'){
            document.getElementById("mySidenav").style.width = "250px";
        }else{
            document.getElementById("mySidenav").style.width = "0";
        }
    }
    function submenu(parent,child){
        document.getElementById('sub_menu_'+parent+'_'+child).classList.toggle('d-none')
    }
</script>
