<?php
session_start();
error_reporting(1);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Adminstrative AreaOnline Quiz </title>
<style>

#footer{
	position:absolute;
	bottom:0;
	left:0;
	width:100%;
	height:47px;
	background-color:gray;
	box-shadow:2px 5px 5px #292929;
	opacity:1.0px;
	border-radius:5px;
	color:white;
	margin-top:350px;
	
}

</style>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");
extract($_POST);
if(isset($submit))
{
	include("../database.php");

	$rs=mysqli_query($conn,"select * from mst_user where login='$loginid' and pass='$pass' ") or die(mysqli_error());
	
	if(mysqli_num_rows($rs)<1)
	{
		echo "<BR><BR><BR><BR><div class=head1> Invalid User Name or Password<div>";
		exit;
		
	}
	$_SESSION['alogin']="true";
	
}
else if(!isset($_SESSION['alogin']))
{
	echo "<BR><BR><BR><BR><div class=head1> Your are not logged in<br> Please <a href=index.php>Login</a><div>";
		exit;
}
?>
<?php
echo "$loginid";
?>
<p class="head1">Welcome to Faculty  </p>
</br></br>
<div style="margin-left:30%;padding-top:-50%">

<h2><p class="style7"><a href="subadd.php">Add Subject</a></p></h2>
<h2><p class="style7"><a href="testadd.php">Add Test</a></p></h2>
<h2><p class="style7"><a href="questionadd.php">Add Question </a></p></h2>
<h2><p class="style7"><a href="option.php">Add Option</a></p></h2>
<p align="center" class="head1">&nbsp;</p>
</div>
<div style="margin-left:10%;padding-top:-90%">
<image src="a.png" style="margin-left:50%;margin-top:-15%;height:190px;width:350px;">
</div>


<div id="footer"></BR>
<h5 ALIGN='CENTER';> ALL RIGHTS ARE RESERVED @ ONLINE QUIZ 2025-26 </h5>
</div>


</body>
</html>
