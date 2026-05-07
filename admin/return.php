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
$rest=mysql_query("select * from student where regno='$row[userid]'");
$row2=mysql_fetch_array($rest);
$ret=mysql_query("select * from course where course_id='$row2[course_id]'");
$row3=mysql_fetch_array($ret);
}

	
if(isset($_POST[submit]))
{

	$returndate=strtotime($_POST[returndate]);
	$duedate=strtotime($_POST[duedate]);
	 $date1=date_create($_POST[duedate]);
$date2=date_create($_POST[returndate]);
$diff=date_diff($date1,$date2);

 $days=$diff->format("%R%a days");
echo "<br>";

$no = 0;
$start = new DateTime($_POST[duedate]);
$end   = new DateTime($_POST[returndate]);
$interval = DateInterval::createFromDateString('1 day');
$period = new DatePeriod($start, $interval, $end);
foreach ($period as $dt)
{
    if ($dt->format('N') == 7)
    {
        $no++;
		
    }
}
	 $noofdays=$days-$no; 
	if($returndate>$duedate)
{
	?>
	<a href="javascript:void(0)" onClick="window.open('addfine.php?stid=<?php echo $row2[regno];?>&noofdays=<?php echo $noofdays;?>&bookid=<?php echo $row1[bookid]; ?>&noofdays=<?php echo $noofdays;?>
	','windowname|','width=500,height=600');return false;">ADD FINE</a>
	
<?php
}
else
{
	$valid="no";
}
$r1=mysql_query("select * from book_issue where status='Returned' and bookid='$row1[bookid]' and userid='$_POST[userid]'");
if(mysql_num_rows($r1) == 1)
{
	$msg= "This Book is already returned";
}
else
{
	$result="insert into bookreturn(issueid,userid,returndate,status,usertype)values('$_POST[issueid]','$_POST[userid]','$_POST[returndate]','Returned','Student')";
	
if(!mysql_query($result,$con))
{
	die("error".mysql_error());
}
else 
{
$msg="Book Returned Successfully...";
mysql_query("update book_issue set status='Returned' where bookid='$row1[bookid]' and userid='$_POST[userid]'");

			$qty=$row1[noofcopies]+1;
	mysql_query("update book set noofcopies='$qty' where bookid='$row1[bookid]'");
}
	}
}
include("adminheader.php");
?>
<html>
<head>
<title>
RETURN BOOK FORM</title>
</head>
<body>

<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	RETURN BOOK
                       
                    </div>
                    
                    <div class="post_body">
<center><font size="5"><?php echo $msg;?></font></center>
<br>
<br>
<form method="post" action="">
<input type="hidden" name="issueid" value="<?php echo $id;?>">
<input type="hidden" name="userid" value="<?php echo $row2[regno];?>">
<table border="1" align="center">
<tr>
<th>Registration Number:</th>
<td><?php echo $row2[regno];?></td>
</tr>
<tr>
<th>Student Name:</th>
<td><?php echo $row2[name];?></td>
</tr>
<tr>
    <td>Course:</td>
    <td><?php echo $row3[course_name];?></td>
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
    <td colspan="2" align="center"><input type="submit" name="submit" value="Return Book" class="CSSButton"/></td>
    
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