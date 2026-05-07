<?php
include("../sqlcon.php");
$res=mysql_query("select * from book_issue where issueid='$_GET[id]'");
while($row=mysql_fetch_array($res))
{
	$id=$row[issueid];
	$i=$row[issuedate];
	$d=$row[duedate];
	$result=mysql_query("select * from book where bookid='$row[bookid]'");
$row1=mysql_fetch_array($result);
$rest=mysql_query("select * from staff where login_id='$row[userid]'");
$row2=mysql_fetch_array($rest);
$ret=mysql_query("select * from course where course_id='$row2[course_id]'");
$row3=mysql_fetch_array($ret);
}

	
if(isset($_POST[submit]))
{
	
	$result="insert into bookreturn(issueid,userid,returndate,status,usertype)values('$_POST[issueid]','$_POST[userid]','$_POST[returndate]','Returned','Staff')";
	
if(!mysql_query($result,$con))
{
	die("error".mysql_error());
}
else 
$msg="Book Returned Successfully...";
			$qty=$row1[noofcopies]+1;
	mysql_query("update book set noofcopies='$qty' where bookid='$row1[bookid]'");
	}

include("adminheader.php");
?>
<html>
<head>
<title>
RETURN BOOK FORM
</title>
</head>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	STAFF RETURN
                       
                    </div>
                    
                    <div class="post_body">
<form method="post" action="">
<input type="hidden" name="issueid" value="<?php echo $id;?>">
<input type="hidden" name="userid" value="<?php echo $row2[login_id];?>">
<table border="1" align="center">
<tr>
<th>Staff Name:</th>
<td><?php echo $row2[name];?></td>
</tr>
<tr>
<th>Login id:</th>
<td><?php echo $row2[login_id];?></td>
</tr>
<tr>
    <td>Designation:</td>
    <td><?php echo $row2[design];?></td>
  </tr>
<tr>
    <td>Book name:</td>
    <td><?php echo $row1[bookname];?></td>
  </tr>
  <tr>
    <td>ISBN:</td>
    <td><?php echo $row1[isbn];?></td>
  </tr>
  <tr>
    <td>Issue Date:</td>
    <td><?php echo $i;?></td>
  </tr>
  <tr>
    <td>Due Date:</td>
    <td><?php echo $d;?></td>
    <input type="hidden" name="duedate" value="<?php echo $d;?>">
  </tr>
  <tr>
    <td>Return Date:</td>
    <td><input type="date" name="returndate"></td>
  </tr>
  <tr>
    <td><input type="submit" name="submit" value="return" class="CSSButton""/></td>
    <td>&nbsp;</td>
  </tr>
  </table>

</form>
<center><?php echo $msg;?></center>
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