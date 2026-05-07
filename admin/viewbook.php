<?php
include("../sqlcon.php");
if(isset($_GET["delid"]))
{
	$del="delete from book where bookid='$_GET[delid]'";
	if(mysql_query($del))
	{
		echo("deleted successfully");
	}
}
include("adminheader.php");
?>
<html>
<head>
<title>viewbook form</title></head>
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
<div id="templatemo_content_container_left">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	VIEW BOOK 
                       
                    </div>
                    
                    <div class="post_body">
<table border="1" width="30%" >
<tr>
<th height="55">Book Category</th><th>Book name</th><th>Isbn</th><th>Title</th><th>Author</th><th>Publisher</th><th>Year of publ</th><th>Edition</th><th>Book code</th><th>Course</th><th>Cost</th><th>Number of copies</th><th>Date of entry</th><th>Status</th><th>Action</th>
</tr>
<?php
$result=mysql_query("select book.*, course.course_name,book_category.bookcat_name from book inner join course on course.course_id=book.course_id inner join book_category on book_category.bookcat_id=book.bookcat_id");
while($row=mysql_fetch_array($result))
{
echo "<tr>";
echo "<td>".$row['bookcat_name']."</td>";
echo "<td>".$row[2]."</td>";
echo "<td>".$row[3]."</td>";
echo "<td>".$row[4]."</td>";
echo "<td>".$row[5]."</td>";
echo "<td>".$row[6]."</td>";
echo "<td>".$row[7]."</td>";
echo"<td>".$row[8]."</td>";
echo "<td>".$row[9]."</td>";
echo "<td>".$row['course_name']."</td>";
echo "<td>".$row[11]."</td>";
echo "<td>".$row[12]."</td>";
echo "<td>".$row[13]."</td>";
echo "<td>".$row[14]."</td>";
echo "<td><a href='book.php?editid=$row[bookid]'>EDIT</a>&nbsp;&nbsp;<a href='viewbook.php?delid=$row[bookid]' onclick='return val()'>DELETE</a></td>";
echo "</tr>";
}
?>
</table>


                    </div>
                    
                </div>

 </div> <!-- end of content left --></div> <!-- end of content -->
    </div> <!-- end of content container -->
    
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <?php include("../footer.php");?>
</body>
</html>
