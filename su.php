<?php
include("header.php");
INCLUDE"menu1.php";
INCLUDE"FOO.PHP";
include("database.php");
?>
<style>
#divusers
{
position:absolute;
top:200;
left:500;
}
</style>
<div id="divusers">
<br>
<?php
echo "<table border=1>";
echo "<th>Subid<th>Subject name<th>delete";
include("database.php");
$sql=mysqli_query($conn,"select * from mst_subject");
$rows=mysqli_num_rows($sql);
while($data=mysqli_fetch_row($sql))
{
echo "<tr><td>$data[0]<td>$data[1]";
echo "<td><a href='del.php?$data[0]'>delete</a>";
}

echo "</table>";
?>				
</div>
