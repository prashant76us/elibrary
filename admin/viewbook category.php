<?php
include("../sqlcon.php");
if(isset($_GET["delid"]))
{
	$del="delete from book_category where bookcat_id='$_GET[delid]'";
	if(mysql_query($del))
	{
		echo("Deleted Successfully");
	}
}
include("adminheader.php");
?>
<html>
<head>
<title>Viewbook Category Form</title>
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
                    	VIEW BOOK CATEGORY
                       
                    </div>
                    
                    <div class="post_body">
<table border="1" width="50%">
<tr>
<th>Bookcat_name</th><th>Status</th>
</tr>
<?php
$res=mysql_query("select * from book_category");
while($row=mysql_fetch_array($res))
{
	echo "<tr>";
echo "<td>".$row[1]."</td>";
echo "<td>".$row[2]."</td>";
echo "<td><a href='book category.php?editid=$row[bookid]'>EDIT</a>&nbsp;&nbsp;<a href='viewbook category.php?delid=$row[0]' onclick='return val()'>DELETE</a></td>";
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
	include("../footer.php");?>
</body>
</html>