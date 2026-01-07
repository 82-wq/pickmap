<html>
<body>
<br><br>
<p style="text-align: left;line-height: 1.0;font-size: 10px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $installment->id }} </p>
<p style="text-align: left;line-height: 0.5;font-size: 10px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format('d/m/Y') }} </p>
<p style="text-align: left;line-height: 1.8;font-weight:  bold ;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Payment Request</p>
<p style="text-align: left;line-height: 1;font-weight:  bold ;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ABN: 40654547645</p>
<p style="width: 100%"></p>
<p style="width: 100%"></p>

<br><br>


<p style="text-align: left;line-height: 1.8;">&nbsp; &nbsp; Dear
	<b>{{ $installment->user->en_first_name .' ' .$installment->user->en_last_name }}</b></p>
<p style="text-align: left;">&nbsp; &nbsp;
							 Regarding contract No <strong>{{ $apply->file_number }}</strong> for visa
							 subclass {{ $installment->visa->short_name }}, please pay the following amount.
</p>


	<table style="display: block;margin-left: 100px;text-align: center;float: right">
		<thead>
		<tr style="background-color: #c3c3c3;">
			<td style="border:1px solid #000;line-height: 1.8;font-weight: bold ;width: 30px">No</td>
			<td style="border:1px solid #000;line-height: 1.8;font-weight: bold ;width: 120px">Payment Subject</td>
			<td style="border:1px solid #000;line-height: 1.8;font-weight: bold ;">Amount</td>
			<td style="border:1px solid #000;line-height: 1.8;font-weight: bold ;width: 50px">GST</td>
			<td style="border:1px solid #000;line-height: 1.8;font-weight: bold ;">Due Date</td>
			<td style="border:1px solid #000;line-height: 1.8;font-weight: bold ;">Total</td>
		</tr>
		</thead>
		<tbody>
		<tr style="font-size: 10px;">
			<td style="border:1px solid #000;line-height: 1.8;width: 30px">1</td>
			<td style="border:1px solid #000;line-height: 1.8;width: 120px">{{ $installment->title }}</td>
			<td style="border:1px solid #000;line-height: 1.8;">{{ $installment->price }} {{ $installment->unit == 'Dollar' ? 'AUD' : 'IRR' }}</td>
			<td style="border:1px solid #000;line-height: 1.8;width: 50px">{{ $installment->gst_percentage }}%</td>
			<td style="border:1px solid #000;line-height: 1.8;">{{ \Carbon\Carbon::createFromFormat('Y-m-d', $date)->addDays(5)->format('d/m/Y') }}</td>
			<td style="border:1px solid #000;line-height: 1.8;">{{ $installment->price + (($installment->price * $installment->gst_percentage)/100) }} {{ $installment->unit == 'Dollar' ? 'AUD' : 'IRR' }}</td>
		</tr>
		</tbody>
	</table>





<p style="text-align: left;line-height: 0.5;"></p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>*Client Account-Agent fees*: </strong> National
											 Australia Bank Limited (NAB Bank)</p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>Account holder: </strong> Mostafa Homapour</p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>Account Number: </strong> 43-913-4726
	<strong>BSB:</strong> 083-004
	<strong>Swift Code:</strong> NATAAU33</p>
<p style="text-align: left;line-height: 0.1;"></p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>*Client Account-Disbursement*: </strong> National
											 Australia Bank Limited (NAB Bank)</p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>Account holder: </strong> Mostafa Homapour</p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>Account Number: </strong> 43-789-2910
	<strong>BSB:</strong> 083-004
</p>
<p style="text-align: left;line-height: 0.1;"></p>
<p style="text-align: left;line-height: 0.1">&nbsp;
    &nbsp;<strong>Address: </strong> &nbsp; Suit 018, 44 Lakeview Dr (Waterman Business Centres Caribbean Park),
</p>
<p style="text-align: left;">&nbsp;
    &nbsp; Scoresby, VIC 3179, Australia
</p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>Phone: </strong> +61457438488</p>
<p style="text-align: left;line-height: 0.1">&nbsp; &nbsp;<strong>WebSite: </strong> https://visapick.com </p>

<p style="text-align: right;line-height: 1.0;"> Regards &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
																	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
<p style="text-align: right;line-height: 1.0;font-weight: bold"> VISAPICK &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
																				   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>

<img style="text-align: right;padding-top: -120px;" width="200" src="https://visapickmap.com/assets/site/visapick-mohr-1.png">

</body>

</html>
