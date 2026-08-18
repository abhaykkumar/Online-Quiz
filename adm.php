<link href="quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");
INCLUDE"menu.PHP";
INCLUDE"FOO.PHP";
include("database.php");
?>

<form name="form1" method="post" action="logi.php">
<table width="490" border="0" style="position:absolute;left:150px; margin-top:50px;">
  <tr><tr></tr>&nbsp;&nbsp;&nbsp;&nbsp;
    <td width="106"><span class="style2"></span></td>
    <td width="132"><span class="style2"><span class="head1"><img src="login.jpg" width="131" height="155"></span></span></td>
    <td width="238"><table width="219" border="0" align="center">
  <tr>
    <td width="163" class="style2">Login ID </td>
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

 <p>&nbsp; </p>
</body>
</html>
