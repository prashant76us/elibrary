<?php
session_start();
include("../sqlcon.php");
include("adminheader.php");
?>
<html>
<head>
<title>
view issue book form</title>
</head>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	SEARCH ISSUED BOOK 
                       
</div>
                    
                    <div class="post_body">
<form action="" method="post">
<table border="1" width="88%">
<tr>
<th>Select the user type:</th>
<td><select name="usertype">
<option value="">--Select--</option>
<option value="Student">Student</option>
<option value="Staff">Staff</option>
</select>
</td>
</tr>
<tr><th colspan="2" align="center"><input type="submit" name="submit" value="Search" class="CSSButton"/></th></tr>
</table>
</form>
<br>
<br>
<br>
<br>

<?php
if(isset($_POST["usertype"]))
{
	?>
<table border="1">
<?php if($_POST[usertype]=='Staff')
{
	?>
<tr>
<th>Staff Name</th><th>Login Id</th><th>Designation</th><th>book name</th><th>ISBN</th><th>Title</th><th>Author</th><th>Edition</th><th>Publisher</th>
</tr>
<?php
}
else
{
	?>
    <tr>
<th>Registration No.</th><th>Student Name</th><th>Course</th><th>Book Name</th><th>ISBN</th><th>Title</th><th>Author</th><th>Edition</th><th>Publisher</th>
</tr>

<?php
}
$res=mysql_query("select * from book_issue where status='issued' and usertype='$_POST[usertype]'");
while($row=mysql_fetch_array($res))
{
	$result=mysql_query("select * from book where bookid='$row[bookid]'");
$row1=mysql_fetch_array($result);
$rest=mysql_query("select * from student where regno='$row[userid]'");
$row2=mysql_fetch_array($rest);
$resu=mysql_query("select * from staff where login_id='$row[userid]'");
$row4=mysql_fetch_array($resu);
$ret=mysql_query("select * from course where course_id='$row2[course_id]'");
$row3=mysql_fetch_array($ret);
	echo "<tr>";
if($_POST[usertype]=='Staff')
{
echo "<td>".$row4[name]."</td>";	
echo "<td>".$row4[login_id]."</td>";
echo "<td>".$row4[design]."</td>";
}
else
{		
echo "<td>".$row2[regno]."</td>";
echo "<td>".$row2[name]."</td>";
echo "<td>".$row3[course_name]."</td>";
}
echo "<td>".$row1[bookname]."</td>";
echo "<td>".$row1[isbn]."</td>";
echo "<td>".$row1[title]."</td>";
echo "<td>".$row1[author]."</td>";
echo "<td>".$row1[edition]."</td>";
echo "<td>".$row1[publisher]."</td>";
if($_POST[usertype]=='Staff')
{
	echo "<td><a href='staffreturn.php?id=$row[0]'>Return Book</a></td>";
}
else
{
echo "<td><a href='return.php?id=$row[0]'>Return Book</a></td>";
}
echo "</tr>";
}


}
echo "</table>";
?>
                 </div>
                    
                </div>

 </div> <!-- end of content left -->

</div> <!-- end of content -->
    </div> <!-- end of content container -->
<?php
	include("../footer.php");?>
</body>
</html>