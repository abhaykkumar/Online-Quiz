<?php
$qs=$_SERVER['QUERY_STRING'];
//echo $qs;
include("database.php");
$sql=mysqli_query($conn,"update mst_user set status='0' where user_id='$qs'");
if($sql)
{
echo "<script>location='r.php';</script>";
echo "<script>alert('User is Disabled');</script>";
}
else
{
echo "Sorry";
}
?>