<?php
session_start();
include("sqlcon.php");
if(isset($_POST[submit]))
{
	if($_POST[usrtype] == "Staff")
	{
		$sql=mysql_query("select * from staff where login_id='$_POST[logid]' and contactno='$_POST[contact]'");
		if(mysql_num_rows($sql) == 1)
		{
			$set=1;

		}
		else 
		$msg= "Invalid Iogin Id and Contact No";
		
		
		
	}
}
if($_POST[usrtype] == "Staff")
{
if(isset($_POST[submit1]))
		{
			$sql1="update staff set password='$_POST[newpswd]' where login_id='$_POST[logid]'";
			if(mysql_query($sql1))
			{
				$msg= "Passowrd Updated Successfully";
			}
		}
		
		
}


if(isset($_POST[submit]))
{
	if($_POST[usrtype] == "Student")
	{
		$sql=mysql_query("select * from student where regno='$_POST[logid]' and contactno='$_POST[contact]'");
		if(mysql_num_rows($sql) == 1)
		{
			$set=1;

		}
		else 
		$msg= "Invalid Login Id and Contact No";
		
		
		
	}
}
if($_POST[usrtype] == "Student")
{
if(isset($_POST[submt1]))
		{
			$sql1="update student set password='$_POST[newpswd]' where regno='$_POST[logid]'";
			if(mysql_query($sql1))
			{
				$msg= "Passowrd Updated Successfully";
			}
		}
		
		
}



include("header.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	FORGOT PASSWORD
                       
                    </div>
                    
                    <div class="post_body">
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    
<?php
if($set!=1)
{
	?>
    <center><font size="5"><?php echo $msg;?></font></center>
 <form action="" method="post">

 <table width="346" height="129" border="1" align="center" >
 <tr>
<td>
Select the usertype:</td>
<td><select name="usrtype">
<option value="">--Select--</option>
<option value="Staff">Staff</option>
<option value="Student">Student</option>
</select></td></tr>
<tr><th>Login id:</th>
<td> <input type="text" name="logid"  /></td></tr>
<tr> <th>Contact no:</th>
<td> <input type="text" name="contact"/> 
</td></tr>
<tr><td colspan="2" align="center"><input type="submit" name="submit" style="font-size:14px" class="CSSButton" /></td></tr>
</table></br></br>
</form>

<?php
}
if($set == 1)
{?>
<form action="" method="post">
 <input type="hidden" name="usrtype" value="<?php echo $_POST[usrtype];?>" />
<table width="346" height="129" border="1" align="center" >
<tr><th>Email Id:</th>
<td><input  type="text" name="email" value="<?php echo $_POST[email];?>" />
<tr> <th>New password:</th>
<td><input type="password" name="newpswd" placeholder="newpswd" title="newpswd"/> </td></tr>
<tr><th> Confirm password:</th>
<td><input type="password" name="cnfpswd" placeholder="confirm password" title="confirm password" /></td>
  </tr>
  <tr><td colspan="2" align="center"><input type="submit" name="submit1" style="font-size:14px"  /></td></tr>
  </table>
  </form><?php
}
?>

</body>
</html>