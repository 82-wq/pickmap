<html>
<head>
	<title>Preview File</title>
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
	<style>
		/* Add a black background color to the top navigation */
		
		.topnav{
			font-family: 'Roboto';
			background-color : #f9556c;
			overflow         : hidden;
		}
		
		/* Add a black background color to the top navigation */
		.topnav{
			position         : relative;
			background-color : #333;
			overflow         : hidden;
		}
		
		/* Style the links inside the navigation bar */
		.topnav a{
			float           : left;
			color           : #f2f2f2;
			text-align      : center;
			padding         : 14px 16px;
			text-decoration : none;
			font-size       : 17px;
		}
		
		/* Change the color of links on hover */
		.topnav a:hover{
			background-color : #ddd;
			color            : black;
		}
		
		/* Add a color to the active/current link */
		.topnav a.active{
			background-color : #04AA6D;
			color            : white;
		}
		
		/* Centered section inside the top navigation */
		.topnav-centered a{
			float     : none;
			position  : absolute;
			top       : 50%;
			left      : 50%;
			transform : translate(-50%, -50%);
		}
		
		/* Right-aligned section inside the top navigation */
		.topnav-right{
			float : right;
		}
		
		/* Responsive navigation menu - display links on top of each other instead of next to each other (for mobile devices) */
		@media screen and (max-width : 600px){
			.topnav a, .topnav-right{
				float   : none;
				display : block;
			}
			
			.topnav-centered a{
				position  : relative;
				top       : 0;
				left      : 0;
				transform : none;
			}
		}
	</style>
</head>
<body style="padding: 0px;margin: 0px;">
@if(in_array($extension,['jpg','png','jpeg','gif','webp','svg','pdf']))
	<div class="topnav">
		
		<!-- Centered link -->
		<div class="topnav-centered">
			<a href="#home" class="active">VisaPickMap</a>
		</div>
		
		<!-- Left-aligned links (default) -->
		<a href="javascript:close();">Return Back</a>
		
		<!-- Right-aligned links -->
		<div class="topnav-right">
			<a href="{{ $url }}" download>Download</a>
		</div>
	
	</div>
	@if(in_array($extension,['jpg','png','jpeg','gif','webp','svg']))
		<center style="padding-top: 20px;">
			<img style="max-width: 1200px" src="{{ $url }}"/>
		</center>
	@elseif(in_array($extension,['pdf']))
		<iframe src="{{ $url }}" frameborder="0" style="width:100%;min-height:100vh;"></iframe>
	@else
		<h3>browser not support format</h3>
	@endif
@elseif(in_array($extension,['doc','docm','docx','docx','txt','csv','xla','xlam','xls','bmp','emf','pot','potm','potx','ppa','ppam','pps','ppsm','ppsx','ppt','pptm','pptx','xlsx']))
	<iframe src="https://view.officeapps.live.com/op/view.aspx?src={{ urlencode($url)}}" frameborder="0" style="width:100%;min-height:100vh;"></iframe>
@else
	<h3>browser not support format</h3>
@endif
</body>

</html>