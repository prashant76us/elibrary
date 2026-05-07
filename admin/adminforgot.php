<?php
session_start();
include("sqlcon.php");
if(isset($_POST["token"]) && ($_POST["token"]==$_SESSION["token"]))
{
if(isset($_POST["submit"]))
{
	$result=mysql_query("select * from admin_reg where user_name='$_POST[logid]' and phoneno='$_POST[phnno]'");
	if(mysql_num_rows($result) == 1)
	{
		$set=1;
	}
	else
	$msg="Invalid User_name or Phone number";
}
unset($_SESSION["token"]);
}
if(isset($_POST[submit1]))
{
 if($_POST[pwd]==$_POST[conpwd])
 {
	$res="update admin_reg set password='$_POST[pwd]' where user_name='$_POST[logid]'";
	if(mysql_query($res))
	{
	$msg= "Updated Successfully";
	}
 }
 else 
 $msg="Password and Confirm Password are not matching";
}

$new_token=md5(time().rand(0,100));
$_SESSION["token"]=$new_token;
include("header.php");
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<script language="javascript">
function validate()
{
	if(document.f1.logid.value=="")
	{
		alert("Enter the user name!");
		return false;
	}
	else if(document.f1.phnno.value=="")
	{
		alert("Enter the phone Number");
		return false;
	}
	
	else return true;
	
}
function val()
{
	 if(document.f2.logid.value=="")
	{
		alert("Enter the User name");
		return false;
	}
	else if(document.f2.pwd.value=="")
	{
		alert("Enter the password");
		return false;
	}
	else if(document.f2.conpwd.value=="")
	{
		alert("Enter the confirm password");
		return false;
	}
	else if(document.f2.pwd.value.length<8 || document.f2.conpwd.value.length>15 )
	{
		alert("Minimum charaters for password is 8 and maximum character is 15");
		document.f2.pwd.focus();

		return false;
	}
	else if(document.f2.pwd.value != document.f2.conpwd.value)
	{
		alert("Password  and confirm password are not matching");
		return false;
	}
	
	return true;
}


</script>
		
</head>
<body>
<center>

<?php 
if($set!=1)
{
?>
<center><font size="5"><?php echo $msg;?></font></center>
<form action="" method="post" name="f1">

<br />
<table width="546" height="241" border=1 align="center" class="listing">
<input type="hidden" name="token" value="<?= $new_token ?>" />
<tr>
<th height="51" colspan="2"><center> <h3><font color="white">Forgot Password</font></h3></center></th></tr>
<tr>
<th height="47" colspan="2"><center>Field marked <font color="red">* </font>are mandantory</center></th></tr>
<tr>
<td height="62">
User name<font color="red">*</font>:</td><td align="center"><input type="text" name="logid" title="Enter the User name"  placeholder="User name"/></td></tr>
<tr>
<td height="62">
Phone number<font color="red">*</font>:</td><td align="center"><input type="text" name="phnno" title="Enter the Phone Number"  placeholder=""/></td></tr>




<tr><td height="69" colspan=2><center><input type="submit" value="Forgot Password" name="submit" onclick="return validate()" class="button-1"/></center></td></tr>
<tr><td height="37" colspan="2"><center>Login here <a href="login.php"><font color="red">Login</font></a></center></td></tr>
</table>
</form>
</center>
<?php
}
else
{
?>
<br />
<center>
<font size="5"><?php echo $msg;?></font>
<form action="" method="post" name="f2">

<br />
<table width="546" height="241" border=1 align="center" class="listing">
<input type="hidden" name="token" value="<?= $new_token ?>" />
<tr>
<th height="36" colspan=2><center> <h3><font color="white">Forgot password</font></h3></center></th></tr>
<tr>
<th height="47" colspan="2"><center>Field marked <font color="red">* </font>are mandantory</center></th></tr>

<tr>
<td height="62">
User name<font color="red">*</font>:</td><td align="center"><input type="text" name="logid" value="<?php echo $_POST[logid];?>"/></td></tr>
<tr>
<td height="62">
New Password<font color="red">*</font>:</td><td align="center"><input type="password" name="pwd" title="Enter the new password"  placeholder="New Password"/></td></tr></tr>

<tr>
<td height="62">
Confirm Password<font color="red">*</font>:</td><td align="center"><input type="password" name="conpwd" title="Enter the confirm password"  placeholder="Confirm Password"/></td></tr>


<tr><td height="69" colspan=2><center><input type="submit" value="Submit" name="submit1" onclick="return val()" class="button-1"/></center></td></tr>
</table>
</form>
</center>
<?php
}
?>
 
    
</body>
</html>