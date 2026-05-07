<?php
session_start();
include("../sqlcon.php");
$d=date("Y/m/d");
$rtdate=mktime(0,0,0,date(m),date(d)+7,date(Y));
$returndate=date("Y/m/d",$rtdate);


$res=mysql_query("select * from book_issue where issueid='$_GET[id]'");
$row=mysql_fetch_array($res);
$result=mysql_query("select * from book where bookid='$row[bookid]'");
$row1=mysql_fetch_array($result);
$rest=mysql_query("select * from student where regno='$row[userid]'");
$row2=mysql_fetch_array($rest);
$ret=mysql_query("select * from course where course_id='$row2[course_id]'");
$row3=mysql_fetch_array($ret);
if(isset($_POST["submit"]))
{
$updt="update book_issue SET issuedate='$d',duedate='$returndate',status='issued' where issueid='$_GET[id]'";
if(mysql_query($updt))
{
	$msg="Book Issued Successfully";
	$qty=$row1[noofcopies]-1;
	mysql_query("update book set noofcopies='$qty' where bookid='$row[bookid]'");
}
else
echo"error".mysql_error();
}

include("adminheader.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Issue Book Form</title>
</head>

<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	ISSUE BOOK
                       
                    </div>
                    
                    <div class="post_body">
<center><font size="5"><?php echo $msg;?></font></center>
<form method="post" action="">
<table width="287" height="301" border="1">
  <tr>
    <td>Registration No.</td>
    <td><?php echo $row2[regno];?></td>
  </tr>
  <tr>
    <td>Student name</td>
    <td><?php echo $row2[name];?></td>
  </tr>
  <tr>
    <td>Course</td>
    <td><?php echo $row3[course_name];?></td>
  </tr>
  <tr>
    <td>Book name</td>
    <td><?php echo $row1[bookname];?></td>
  </tr>
  <tr>
    <td>ISBN</td>
    <td><?php echo $row1[isbn];?></td>
  </tr>
  <tr>
    <td>Title</td>
    <td><?php echo $row1[title];?></td>
  </tr>
  <tr>
    <td>Author</td>
    <td><?php echo $row1[author];?></td>
  </tr>
  <tr>
    <td>Edition</td>
    <td><?php echo $row1[edition];?></td>
  </tr>
  <tr>
    <td>Publisher</td>
    <td><?php echo $row1[publisher];?></td>
  </tr>
  <tr>
    <td><input type="submit" name="submit" value="issue" class="CSSButton"/></td>
    <td>&nbsp;</td>
  </tr>
</table>

</form>

          </div>
                    
                </div>

 </div> <!-- end of content left -->
        <?php
		include("sidebar.php");
		?>
		       
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("../footer.php");?>
</body>
</html>