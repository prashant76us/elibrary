<?php
include("sqlcon.php");
if(isset($_GET["delid"]))
{
	$del="delete from course where course_id='$_GET[delid]'";
	if(mysql_query($del))
	{
		echo("deleted successfully");
	}
}
include("header.php");
?>
<html>
<head>
<title>
Viewcourse Form
</title>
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
            <div class="templatemo_post">
                    <div class="post_title">
                    	VIEW COURSE
                       
                    </div>
                    
                    <div class="post_body">
<table border="1" width="72%" align="center">
<tr>
<th>Course_name</th><th>Call_no</th><th>Status</th><th>Action</th>
</tr>
<?php
$result=mysql_query("select * from course");
while($row=mysql_fetch_array($result))
{
echo "<tr>";
echo "<td>".$row[1]."</td>";
echo "<td>".$row[2]."</td>";
echo "<td>".$row[3]."</td>";
echo "<td><a href='course.php?editid=$row[course_id]'>EDIT</a>&nbsp;&nbsp;<a href='viewcourse.php?delid=$row[course_id]' onclick='return val()'>DELETE</a></td>";
echo "</tr>";
}
?>
</table>


                    </div>
                    
                </div>

 </div> <!-- end of content left -->
 <?php include("sidebar.php");?>
 </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>
</body>
</html>

