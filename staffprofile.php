<?php
session_start();
include("sqlcon.php");
$res=mysql_query("select * from staff where login_id='$_SESSION[sid]'");
while($row=mysql_fetch_array($res))
{
	
	$a=$row[name];
	$b=$row[address];
	$c=$row[contactno];
	$d=$row[dateofjoin];
	$e=$row[login_id];
	$f=$row[password];
	$g=$row[design];
}
	
	 
if(isset($_POST['token']) && ($_POST['token']==$_SESSION['token']))
{
if(isset($_POST["submit"]))
{
	$updt="update staff set staff name='$_POST[name]',address='$_POST[addr]',contactno='$_POST[contno]',dateofjoin='$_POST[doj]',loginid='$_POSTlogid]',password='$_POST[pwd],'designation='$_POST[design]' where login_id='$_SESSION[sid]'";
if(mysql_query($updt))
{
	echo "Updated Succesfully";
}
}
unset($_SESSION['token']);
}
$new_token = md5(time(). rand(0,100));
$_SESSION['token']=$new_token;	
include("staffheader.php");
?>
<html>
<head>
<title>
Registration Form</title>
<script language="javascript">
function validate()
{
if(document.f1.name.value=="" || document.f1.addr.value=="" || document.f1.contno.value=="" || document.f1.doj.value=="" || document.f1.logid.value=="" || document.f1.pwd.value=="" || document.f1.design.value=="")
	{
		alert("Enter all the fields");
	}
	if(document.f1.name.value=="")
    {
	alert("Enter staff name");
	document.f1.name.focus();
	return false;
    }
	else if(document.f1.addr.value=="")
	{
		alert("Enter Staff Address");
		document.f1.addr.focus();
		return false;
	}
	else if(document.f1.contno.value=="")
	{
		alert("Enter Staff Contact no");
		document.f1.contno.focus();
		return false;
	}
	else if(document.f1.contno.value.length<5 || document.f1.contno.value.length>11 )
  	{
		alert("Not valid number");
		document.f1.contno.focus();
		return false; 
	}
	else if(document.f1.doj.value=="")
	{
		alert("Enter Staff Date Of Join");
		document.f1.doj.focus();
		return false;
	}
	else if(document.f1.logid.value=="")
	{
		alert("Enter Staff Login id");
		document.f1.logid.focus();
		return false;
	}
	else if(document.f1.pwd.value=="")
	{
		alert("Enter Staff Password");
		document.f1.pwd.focus();
		return false;
	}
	else if(document.f1.pwd.value.length<8 || document.f1.pwd.value.length>15 )
	{
		alert("minimum charaters for password is 8 and maximum character is 15");
		document.f1.pwd.focus();

		return false;
	}
	else if(document.f1.design.value=="")
	{
		alert("Enter Staff Designation");
		document.f1.design.focus();
		return false;
	}
	else
	return true;
}
	

function ValidateAlpha() 
{ 
var keyCode = window.event.keyCode; 
if ((keyCode < 65 || keyCode > 90) && (keyCode < 97 || keyCode > 123) && keyCode != 32) 
{ 
window.event.returnValue = false; 
alert("Enter only letters"); 
} 
} 
function isNumberKey(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            {
				window.event.returnValue = false; 
alert("Enter only Numbers");
			}
         return true;
      }

</script>
</head>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    MY PROFILE
                       
                    </div>
                    
                    <div class="post_body">
<form method="post" action="" name="f1">
<center><table border="1" width="76%">
<input type="hidden" name="token" value="<?= $new_token?>" />
<tr>
<th>Name:</th><td><input type="text" name="name" value="<?php echo $a;?>" onKeyPress="ValidateAlpha();"/></td>
</tr>
<tr>
<th>Address:</th><td><textarea name="addr" rows="3"  /><?php echo $b;?> </textarea></td>
</tr>
<tr>
<th>Contact No:</th><td><input type="text" name="contno" value="<?php echo $c;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Date Of Join:</th><td><input type="date" name="doj" value="<?php echo $d;?>" /></td>
</tr>
<tr>
<th>Login id:</th>
<td><input type="text" name="logid" value="<?php echo $e;?>" /></td></tr>
<tr>
<th>Password:</th><td><input type="password" name="pwd" value="<?php echo $f;?>" /></td>
</tr>
<tr>
<th>Designation:</th><td><input type="text" name="design" value="<?php echo $g;?>" onKeyPress="ValidateAlpha();"/></td>
</tr>
<tr><td colspan="2" align="center"><input type="submit" name="submit" value="update" class="CSSButton" onClick="return validate()"/>
<input type="reset" value="Clear" class="CSSButton"/></td>
</tr>
</table>
</center>
</form>
<center><?php echo $msg;?></center>


                    </div>
                    
                </div>

 </div> <!-- end of content left -->
        <?php
		include("staffsidebar.php");
		?>
		       
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>
</body>
</html>
