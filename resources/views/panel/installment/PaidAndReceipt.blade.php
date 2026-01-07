<html>
<body>
<br><br>
<p style="text-align: left;line-height: 1.0;font-size: 10px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $installment->id }} </p>
<p style="text-align: left;line-height: 0.5;font-size: 10px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format('d/m/Y') }} </p>
<p style="text-align: left;line-height: 1.8;font-weight:  bold ;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Receipt </p>
<p style="text-align: left;line-height: 1;font-weight:  bold ;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ABN: 40654547645 </p>
<p style="width: 100%"></p>
<p style="width: 100%"></p>
<p style="width: 100%"></p>
<br><br>
<br><br>

<p style="text-align: left;line-height: 1.8;">&nbsp; &nbsp; Dear <b>{{ $installment->user->en_first_name .' ' .$installment->user->en_last_name }}</b> </p>
<p style="text-align: left;">&nbsp; &nbsp;
							 Regarding contract No <strong>{{ $apply->file_number }} </strong> for visa subclass {{ $installment->visa->short_name }},
							 This is to inform that <strong>{{ ($installment->price + (($installment->price * $installment->gst_percentage)/100) ) . ($installment->unit == 'Dollar' ? 'AUD' : 'IRR') }}</strong>

							 has been received by direct deposit into our client account. We will inform you once we invoice the money.
</p>
<p style="text-align: left;line-height: 1.8;"></p>
<p style="text-align: right;line-height: 1.5;">  Regards &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
<p style="text-align: right;line-height: 0.5;font-weight: bold">   VISAPICK &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>

<img style="text-align: right;padding-top: -120px;" width="200" src="https://visapickmap.com/assets/site/visapick-mohr-1.png">

</body>

</html>