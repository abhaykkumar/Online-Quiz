<html>
<?phpinclude("menu.php")?>
<head>
<title>New user signup </title>
<style>

#footer{
  position: relative;
  border: 5px;
	left:0;
  bottom:0;
	width:100%;
	height:37px;
	background-color:gray;
	box-shadow:2px 5px 5px #292929;
	opacity:1.0px;
	border-radius:5px;
	color:white; 
  margin-top:190px;
}

</style>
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
  if(document.form1.as.value=="")
  {
    alert("Please select reg person");
	document.form1.as.focus();
	return false;
  }
  
</script>
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include("header.php");
INCLUDE("menu.PHP");

include("database.php");
?>
 <table width="100%" border="0"  >
   <tr>
     <td width="155" rowspan="2" valign="top"><span class="style8"><img src="images/connected_multiple_big.jpg" width="155" height="135"></span></td>
 <h1><span class="style8" style="position:absolute;left:120px; margin-top:30px;">New User Signup</span></h1>
   <tr>
     <td><form name="form1" method="post" action="signupuser.php" onSubmit="return check();" style="position:absolute;left:120px; margin-top:-40px;">
       <table width="301" border="0" align="left" style="position:absolute; padding-top:20px;">
         <tr>
           <td><div align="left" class="style7">Login Id </div></td>
           <td><input type="text" name="lid"></td>
         </tr>
         <tr>
           <td class="style7">Password</td>
           <td><input type="password" name="pass"></td>
         </tr>
         <tr>
           <td class="style7">Confirm Password </td>
           <td><input name="cpass" type="password" id="cpass"></td>
         </tr>
         <tr>
           <td class="style7">Name</td>
           <td><input name="name" type="text" id="name"></td>
         </tr>
         <tr>
           <td valign="top" class="style7">Address</td>
           <td><textarea name="address" id="address"></textarea></td>
         </tr>
         <tr>
           <td valign="top" class="style7">City</td>
           <td><input name="city" type="text" id="city"></td>
         </tr>
         <tr>
           <td valign="top" class="style7">Phone</td>
           <td><input name="phone" type="text" id="phone"></td>
         </tr>
         <tr>
           <td valign="top" class="style7">E-mail</td>
           <td><input name="email" type="text" id="email"></td>
         </tr>
		 <tr>
<td valign="top" class="style7">Register</td>
<td><select name="re" id="as"  >
		<option>---select reg person----</option>
		<option>student</option>
		<option>Faculty</option>
		</select>
		</td>
			</tr>
         <tr>
           <td>&nbsp;</td>
           <td><input type="submit" name="Submit" value="Signup">
           </td>
		  
         </tr>
		 
       </table>
     </form></td>
   </tr>
 </table>
 <img src="re.jpg" style="position:absolute;left:450px; margin-top:-100px; width:600px;">
 <p>&nbsp; </p>
<div id="footer"></BR>
 <h5 ALIGN='CENTER';> ALL RIGHTS ARE RESERVED @ ONLINE QUIZ 2024-25 </h5>
</div>
</body>
</html>
