<?php
$qs=$_SERVER['QUERY_STRING'];
//echo $qs;
include("database.php");
//include("../database.php");
$sql=mysqli_query($conn,"update mst_user set status='1' where user_id='$qs'");
if($sql)
{

echo "<script>location='r.php';</script>";
echo "<script>alert('User is Now Activated');</script>";
}
else
{
echo "Sorry";
}
?>