<?php
include("../sqlcon.php");
if(isset($_GET["delid"]))
{
	$del="delete from student where regno='$_GET[delid]'";
	if(mysql_query($del))
	{
		echo("deleted successfully");
	}
}
$res=mysql_query("select * from student");
include("../studentheader.php");
?>
<html>
<head>
<title>
view student</title>
</head>
<script language="javascript">
function val()
{
	var flag=confirm("Do you want to delete?");
	if(!flag)
	return false;
	else
	return true;
}
</script>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            
                    
                   
<center><table width="80%" height="30" border="1" align="center">
<tr>
<th>Regno</th><th>Name</th><th>Image</th><th>Course</th><th>Semester</th><th>Contactno</th><th>Address</th><th>Date</th><th>Password</th>
<th>Action</th></tr>
<?php
$res=mysql_query("select student.*,course.course_name from student inner join course on course.course_id=student.course_id");
while($row=mysql_fetch_array($res))
{
echo "<tr>";
echo"<td>".$row[0]."</td>";
echo "<td>".$row[1]."</td>";
echo "<td><img src='$row[2]' width=80 height=50/></td>";
echo "<td>".$row[3]."</td>";
echo "<td>".$row[4]."</td>";
echo "<td>".$row[5]."</td>";
echo "<td>".$row[6]."</td>";
echo "<td>".$row[7]."</td>";
echo "<td>".$row[8]."</td>";
echo "<td><a href='student.php?editid=$row[0]'>EDIT</a>&nbsp;&nbsp;<a href='viewstudent.php?delid=$row[0]' onclick='return val()'>DELETE</a></td>";
echo "</tr>";
}
?>

</table>
</center>
                    
   </div>
   </div>          

 </div> <!-- end of content left -->
 
 </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
    <br />
     <?php include("../footer.php");?>
</body>
</html>
