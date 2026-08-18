<?php
session_start();
require("../database.php");
include("header.php");
error_reporting(1);
?>
<link href="../quiz.css" rel="stylesheet" type="text/css">
<?php
extract($_POST);

echo "<BR>";
if (!isset($_SESSION['alogin']))
{
	echo "<br><h2><div  class=head1>You are not Logged On Please Login to Access this Page</div></h2>";
	echo "<a href=index.php><h3 align=center>Click Here for Login</h3></a>";
	exit();
}
echo "<h2 class=head1>Add Question </h2>";
if($_POST['submit']=='Save' || strlen($_POST['testid'])>0 )
{
extract($_POST);
mysqli_query($conn,"insert into mst_question(test_id,que_desc,ans1,ans2,ans3,ans4,true_ans) values ('$testid','$addque','$ans1','$ans2','$ans3','$ans4','$anstrue')") or die(mysqli_error());
echo "<p align=center>Question Added Successfully.</p>";
unset($_POST);
}
?>
<html>
<?phpinclude("menu.php")?>
<head>
<title>New user signup </title>
<style>
body{
  height:100vh;
}
#footer{
  display:sticky;
  position: bottom;
	left:0;
  bottom:0;
	width:100%;
	height:37px;
	background-color:gray;
	box-shadow:2px 5px 5px #292929;
	opacity:1.0px;
	border-radius:5px;
	color:white; 
  margin-top:20px;
  margin-bottom:30px;
  padding-bottom:10px;
}

</style>
<SCRIPT LANGUAGE="JavaScript">
function check() {
mt=document.form1.addque.value;
if (mt.length<1) {
alert("Please Enter Question");
document.form1.addque.focus();
return false;
}
a1=document.form1.ans1.value;
if(a1.length<1) {
alert("Please Enter Answer1");
document.form1.ans1.focus();
return false;
}
a2=document.form1.ans2.value;
if(a1.length<1) {
alert("Please Enter Answer2");
document.form1.ans2.focus();
return false;
}
a3=document.form1.ans3.value;
if(a3.length<1) {
alert("Please Enter Answer3");
document.form1.ans3.focus();
return false;
}
a4=document.form1.ans4.value;
if(a4.length<1) {
alert("Please Enter Answer4");
document.form1.ans4.focus();
return false;
}
at=document.form1.anstrue.value;
if(at.length<1) {
alert("Please Enter True Answer");
document.form1.anstrue.focus();
return false;
}
return true;
}
</script>
<?php
session_start();
error_reporting(1);
?>
<div style="margin:auto;width:100%;height:250px;text-align:left;left=450px;margin-left:60px">
<form name="form1" method="post" onSubmit="return check();">
  <table width="80%" height="100%" border="1" align="center"">
    <tr>
      <td width="24%" height="22"><div align="left"><strong>Select Test Name </strong></div></td>
      <td width="1%" height="25">  
      <td width="75%" height="32"><select name="testid" id="testid">
<?php
$rs=mysqli_query($conn,"Select * from mst_test order by test_name");
	  while($row=mysqli_fetch_array($rs))
{
if($row[0]==$testid)
{
echo "<option value='$row[0]' selected>$row[2]</option>";
}
else
{
echo "<option value='$row[0]'>$row[2]</option>";
}
}
?>
      </select>
        
    <tr>
        <td height="26"><div align="left"><strong> Enter Question </strong></div></td>
        <td>&nbsp;</td>
	    <td><textarea name="addque" cols="80" rows="1" id="addque"></textarea></td>
    </tr>
    <tr>
      <td height="26"><div align="left"><strong>Enter Answer1 </strong></div></td>
      <td>&nbsp;</td>
      <td><input name="ans1" type="text" id="ans1" size="85" maxlength="85"></td>
    </tr>
    <tr>
      <td height="26"><strong>Enter Answer2 </strong></td>
      <td>&nbsp;</td>
      <td><input name="ans2" type="text" id="ans2" size="85" maxlength="85"></td>
    </tr>
    <tr>
      <td height="26"><strong>Enter Answer3 </strong></td>
      <td>&nbsp;</td>
      <td><input name="ans3" type="text" id="ans3" size="85" maxlength="85"></td>
    </tr>
    <tr>
      <td height="26"><strong>Enter Answer4</strong></td>
      <td>&nbsp;</td>
      <td><input name="ans4" type="text" id="ans4" size="85" maxlength="85"></td>
    </tr>
    <tr>
      <td height="26"><strong>Enter True Answer </strong></td>
      <td>&nbsp;</td>
      <td><input name="anstrue" type="text" id="anstrue" size="85" maxlength="85"></td>
    </tr>
    <tr>
      <td height="36"></td>
      <td>&nbsp;</td>
      <td><input type="submit" name="submit" value="Add" ></td>
    </tr>
  </table>
</form>
<p>&nbsp; </p>
</div>
<div id="footer"></BR>
 <h5 ALIGN='CENTER';> ALL RIGHTS ARE RESERVED @ ONLINE QUIZ 2024-25 </h5>
</div>
