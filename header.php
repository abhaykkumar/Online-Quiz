
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
}
-->
</style>
<!DOCTYPE html> 
<html>
<head>
  <title>Online Examination System</title>
  <meta name="description" content="website description" />
  <meta name="keywords" content="website keywords, website keywords" />
  <meta http-equiv="content-type" content="text/html; charset=windows-1252" />


  <style>
  *{
  margin:0px;
  }
  
  #header
{
margin:0px;
padding:0px;
width:100%;
height:130px;
 background-color:red;
 box-shadow:2px 5px 5px white;
 opacity:1.0px;
 border-radius:5px;
}
#tit{
position:absolute;
top:40px;
left:550px;
color:white;
font: 22px Algerian, sans-serif; 
box-shadow:0px 2px 0px white;
}
</style>
</head>
<img border="0" src="image/topright.jpg" width="203"  height="128" align="right">
<body bgcolor="WHITE">
<div id="header">
<div id="tit">
<h2 align="center">ONLINE QUIZ</h2>
</div>
</div>
</body>
</html>

<table border="0" width="100%" cellspacing="0" cellpadding="0" bgcolor="#000000" background="img/blackbar.jpg">
  <tr>
    <td width="100%" align="right"><img border="0" src="image/blackbar.jpg" width="89" height="15"></td>
  </tr>
  </Table>
  <Table width="100%">
  <tr>
  <td>
  <?php @$_SESSION['login']; 
  error_reporting(1);
  ?>
  </td>
    <td>
	<?php
	if(isset($_SESSION['login']))
	{
	 echo "<div align=\"right\"><strong><a href=\"index.php\"> Home </a>|<a href=\"signout.php\">Signout</a></strong></div>";
	 }
	 else
	 {
	 	echo "&nbsp;";
	 }
	?>
	</td>
	
  </tr>
  
</table>
