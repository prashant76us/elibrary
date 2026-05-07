<?php
include("../sqlcon.php");
$res=mysql_query("select * from staff");
include("adminheader.php");
?>
<html>
<head><title>Viewstaff Form</title></head>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
           <h3>VIEW STAFF</h3>
<table border="1" width="50%">
<tr>
<th>Staff_id</th><th>Name</th><th>Address</th><th>Contactno</th><th>Dateofjoin</th><th>Loginid<th>Password</th><th>Designation</th>
</tr>
<?php
while($row=mysql_fetch_array($res))
{
echo "<tr>";
echo"<td>".$row[0]."</td>";
echo "<td>".$row[1]."</td>";
echo "<td>".$row[2]."</td>";
echo "<td>".$row[3]."</td>";
echo "<td>".$row[4]."</td>";
echo "<td>".$row[5]."</td>";
echo "<td>".$row[6]."</td>";
echo "<td>".$row[7]."</td>";
echo"</tr>";
}
?>
</table>


                   

 </div> <!-- end of content left -->
     
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("../footer.php");?>
</body>
</html>