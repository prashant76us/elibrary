<?php
session_start();
include("../sqlcon.php");
if(isset($_POST["submit"]))
{

     $result=mysql_query("select * from admin_reg where user_name='$_POST[name]'and password='$_POST[pw]'");
	 if(mysql_num_rows($result) == 1)
	 {
		 $_SESSION["uid"]=$_POST["name"];
		header("Location: home.php");
	 }
	 else
	 $msg="Invalid username or password";
	
}
include("adminheader.php");
?>

<html>
<head>
<title>Login</title>
<script language="javascript">
function validate()
{
	if(document.f1.name.value=="" || document.f1.pw.value=="")
	{
		alert("Enter all the fields");
		return false;
	}
	else if(document.f1.name.value=="")
    {
	alert("Enter User Name");
	document.f1.name.focus();
	return false;
    }
	else if(document.f1.pw.value=="")
	{
		alert("Enter Password");
		document.f1.pw.focus();
		return false;
	}
	else if(document.f1.pw.value.length<8 || document.f1.pw.value.length>15 )
	{
		alert("Minimum charaters for password is 8 and maximum character is 15");
		document.f1.pw.focus();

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
                 
                    
                    <div class="post_body">
<form name="f1" action="" method="post">
<table width="400" height="153" border=1 align="center">

  <tr>
<td align="center">User name</td>
<th><input type="text" name="name" onKeyPress="ValidateAlpha();"/>
</th></tr>
<tr>
<td align="center">Password</td>
<th><input type="password" name="pw" />
</th></tr>
<tr>
<td colspan=2 align="center"><input type="submit" align="center" name="submit" value="Login" class="CSSButton" onClick="return validate()"/></td>
</tr>
</table>
</form>
<center><font size"5"><?php echo $msg;?></font></center>
                    </div>
                    
                </div>

 </div> <!-- end of content left -->
       
		       
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    
</body>
</html>