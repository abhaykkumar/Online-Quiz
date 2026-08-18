<?php
session_start()
?>

<html>
<head>
<title>Faculty Login - Online Exam</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");
?>
<a href="../index.php">Back to Home page</a>&nbsp;&nbsp<button onclick="goBack()">Go To Homepage</button>

<script>
function goBack() {
    window.history.back();
}
</script>
<p class="head1">Faculty Login </p>
<form name="form1" method="post" action="login.php">
<table width="450" border="0" style="position:absolute;left:350px; margin-top:0px;">
  <tr><tr></tr>&nbsp;&nbsp;&nbsp;&nbsp;
    <td width="106"><span class="style2"></span></td>
    <td width="132"><span class="style2"><span class="head1"><img src="login.jpg" width="131" height="175"></span></span></td>
    <td width="238"><table width="219" border="0" align="center">
  <tr>
    <td width="173" class="style2">Login ID </td>
    <td width="149"><input name="loginid" type="text" id="loginid"></td>
  </tr>
  <tr>
    <td class="style2">Password</td>
    <td><input name="pass" type="password" id="pass"></td>
  </tr>
  <tr>
    <td class="style2">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td class="style2">&nbsp;</td>
    <td><input name="submit" type="submit" id="submit" value="Login"></td>
  </tr>
</table></td>
  </tr>
  
</table>
</form>
<?php
INCLUDE ("FOO.PHP");
?>
</body>
</html>
