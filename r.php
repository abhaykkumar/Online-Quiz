
<body>
<?php
include("header.php");
INCLUDE"menu1.PHP";
INCLUDE"FOO.PHP";
include("database.php");
?>


<style>
#divusers
{
position:absolute;
top:250;
right:400;
}
</style>
<div id="divusers">
<?php
echo "<table border=1>";
echo "<th>Userid<th>Login<th>Password<th>Username<th>Address<th>City<th>Phone<th>Email<th>User<th>Status<th colspan='2'>Permission<th colspan='2'>delate";
include("../database.php");
$sql=mysqli_query($conn,"select * from mst_user");
$rows=mysqli_num_rows($sql);
while($data=mysqli_fetch_row($sql))
{
echo "<tr><td>$data[0]<td>$data[1]<td>$data[2]<td>$data[3]<td>$data[4]<td>$data[5]<td>$data[6]<td>$data[7]<td>$data[8]<td>$data[9]<td>$data[10]";
echo "<td><a href='accept1.php?$data[0]'>Accept</a>";
echo "<td><a href='reject.php?$data[0]'>Reject</a>";
echo "<td><a href='delete1.php?$data[0]'>delete</a>";
}

echo "</table>";
?>
</div>