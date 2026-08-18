<?php
session_start();
include("header.php");
INCLUDE"menu.PHP";
INCLUDE"FOO.PHP";
include("database.php");
?>
<?php

//extract($_POST);
if(isset($_POST['submit']))
{
	$loginid = $_POST['loginid'];
	$pass = $_POST['pass'];
	//echo "select * from mst_admin where loginid='$loginid' and pass='$pass'";die;
	$rs=mysqli_query($conn,"select * from mst_admin where loginid='$loginid' and pass='$pass'") or die(mysqli_error());
	if(mysqli_num_rows($rs)<1)
	{
		echo "<BR><BR><BR><BR><div class=head1> Invalid User Name or Password<div>";
		exit;
		
	}
	$_SESSION['alogin']="true";
	echo"<script>location='admin.php';</script>";
}
else if(!isset($_SESSION['alogin']))
{
	echo "<BR><BR><BR><BR><div class=head1> Your are not logged in<br> Please ><a href=index.php>Login</a><div>";
		exit;
}
?>