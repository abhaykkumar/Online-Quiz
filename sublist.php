<?php
session_start();
INCLUDE"FOO.PHP";
?>
<style>
#divusers
{
position:absolute;
top:200;
left:300;
}
</style>
<?php
include("header.php");
?>
<html>
<head>
<title>Online Quiz - Quiz List</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="quiz.css" rel="stylesheet" type="text/css">
</head>
<body>
<div id="divusers">
<?php

include("database.php");
echo "<h2 class=head1> Select Subject to Give Quiz </h2>";
$rs=mysqli_query($conn,"select * from mst_subject");
echo "<table align=center>";
while($row=mysqli_fetch_row($rs))
{
	echo "<tr><td align=center><a href=showtest.php?subid=$row[0]><font size=4><h2>$row[1]</h2></font></a>";
}
echo "</table>";
?>
</div>
</body>
</html>
