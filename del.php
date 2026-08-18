<?php
$qs=$_SERVER['QUERY_STRING'];
echo $qs;
include("database.php");
$sql=mysqli_query($conn,"delete from mst_subject where sub_id='$qs'");
//$sql=mysqli_query("delete from user_reg  where Empid='$qs'");
if($sql)
{
echo "<script>location='su.php';</script>";
echo "<script>alert('User is Disabled');</script>";
}
else
{
echo "Sorry";
}
?>
