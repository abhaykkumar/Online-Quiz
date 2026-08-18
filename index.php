<?php
session_start();
?>

<?php
INCLUDE("FOO.PHP");
?>
<html>
<head>
<title>Welcome To Online Exam</title>
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php
@session_start();
include("header.php");
INCLUDE("menu.PHP");

include("database.php");
 extract($_POST);

if(isset($_POST['submit']))
{
 $loginid = $_POST['loginid'];
 $pass = $_POST['pass'];
	$rs = mysqli_query ($conn, "select * from mst_user where login='$loginid' and pass='$pass' ");
	if(mysqli_num_rows($rs)<1)
	{
		$found="N";
	}
	else
	{
		$_SESSION['login']=$loginid;
	}
}
if (isset($_SESSION['login']))
{
	echo"hi";
echo"<script>location='ulog.php'</script>";
exit;
}
?>

<table width="100%" border="0">

  <tr>
    <td width="70%" height="25">&nbsp;</td>
	  <td width="1%" bgcolor="#CC3333"><div align="center" class="style1">Student Login </div></td>  
  </tr>
  <tr>
    <td height="296" valign="top"><div align="center">
        <h1 class="style8">Welcome To Online Quiz</h1>
      <span class="style5"><img src="image/paathshala.jpg" width="230" height="50"><span class="style7"><img src="images/bookpg.JPG" width="210" height="80"></span>        </span>
        <param name="movie" value="english theams two brothers.dat">
        <param name="quality" value="high">
        <param name="movie" value="Drag to a file to choose it.">
        <param name="quality" value="high">
        <param name="BGCOLOR" value="#FFFFFF">
<p align="left" class="style5">&nbsp;</p>
      <blockquote>
          <p align="left" class="style4"><span class="style6" style="color:brown";>Wel Come to Online 
            exam. This Site will provide the quiz for various subject of interest. 
            You need to login for the take the online exam.Online Examination is a growing need day -by- day because of the 24*7 lifestyle. In the traditional offline mode there is a requirement
			of a group of people at the same time to take and give the examination maintaining all the authentic practice or transparency.</span></p>
      </blockquote>
    </div></td>
    <td valign="top">
	
	<form name="form1" method="post" action="">
      <table width="200" border="0">
        <tr>
          <td><span class="style2">Login ID </span></td>
          <td><input name="loginid" type="text" id="loginid2"></td>
        </tr>
        <tr>
          <td><span class="style2">Password</span></td>
          <td><input name="pass" type="password" id="pass2"></td>
        </tr>
        <tr>
          <td colspan="2"><span class="errors">
            <?php
		  if(isset($found))
		  {
		  	echo "Invalid Username or Password";
		  }
		  ?>
          </span></td>
          </tr>
        <tr>
          <td colspan=2 align=center class="errors">
		  <input name="submit" type="submit" id="submit" value="Login">		  </td>
        </tr>
        <tr>
          <td colspan="2" bgcolor="#CC3300"><div align="center"><span class="style4">New Student? <a href="signup.php">Signup Free</a></span></div></td>
          </tr>
      </table>
      <div align="center">
        <p class="style5">        </p>
        </div>
    </form>
    </td>
   </tr>
</table>
</body>
</html>
