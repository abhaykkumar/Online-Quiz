<html>
<head>
<title>New user signup </title>
<script language="javascript">
function check()
{

 if(document.form1.lid.value=="")
  {
    alert("Plese Enter Login Id");
	document.form1.lid.focus();
	return false;
  }
 
 if(document.form1.pass.value=="")
  {
    alert("Plese Enter Your Password");
	document.form1.pass.focus();
	return false;
  } 
  if(document.form1.cpass.value=="")
  {
    alert("Plese Enter Confirm Password");
	document.form1.cpass.focus();
	return false;
  }
  if(document.form1.pass.value!=document.form1.cpass.value)
  {
    alert("Confirm Password does not matched");
	document.form1.cpass.focus();
	return false;
  }
  if(document.form1.name.value=="")
  {
    alert("Plese Enter Your Name");
	document.form1.name.focus();
	return false;
  }
  if(document.form1.address.value=="")
  {
    alert("Plese Enter Address");
	document.form1.address.focus();
	return false;
  }
  if(document.form1.city.value=="")
  {
    alert("Plese Enter City Name");
	document.form1.city.focus();
	return false;
  }
  if(document.form1.phone.value=="")
  {
    alert("Plese Enter Contact No");
	document.form1.phone.focus();
	return false;
  }
  if(document.form1.email.value=="")
  {
    alert("Plese Enter your Email Address");
	document.form1.email.focus();
	return false;
  }
  e=document.form1.email.value;
		f1=e.indexOf('@');
		f2=e.indexOf('@',f1+1);
		e1=e.indexOf('.');
		e2=e.indexOf('.',e1+1);
		n=e.length;

		if(!(f1>0 && f2==-1 && e1>0 && e2==-1 && f1!=e1+1 && e1!=f1+1 && f1!=n-1 && e1!=n-1))
		{
			alert("Please Enter valid Email");
			document.form1.email.focus();
			return false;
		}
  return true;
  }
  
</script>
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");
INCLUDE("menu.PHP");
INCLUDE("FOO.PHP");
include("database.php");
?>
<body>
<div style="position:absolute;left:200px; right:50; top:210px; width:400px; height:240px;  border:2px solid #000066; background-color:#E9E9E9;">
<!--<div align="center" style="margin-top:200px; font-family:arial italic; color: #0000FF;">-->
<!--<iframe  style="position:absolute; top:150; right:50; width:500; height:500" name="display"> -->
<center><font color="#330000" face="Times New Roman, Times, serif" size='5'>Contact Us</font><br />
-------------------------
<address>
MainRoad
<br>
Khairatabad,oposit of APSPDCL
<br>
Patna-10
<br>
emailid: swatisinghinfo@Automation of civil courts.com
<br>

Contact no: 9754216324,9099792676.
</address></center>
</div>

</div>
<img src="co.jpg" width="300px" height="250"  style="position:absolute; top:190px; left:650px; border-radius:3px;"/>

</body>


 <p>&nbsp; </p>
</body>
</html>
