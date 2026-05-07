<?php
session_start();
include("sqlcon.php");
if(isset($_POST['token']) && ($_POST['token']==$_SESSION['token']))
{
if(isset($_POST["submit"]))
{
$result="insert into admin_reg(admin_name,user_name,password,gender,designation,email,phoneno) values('$_POST[name]','$_POST[uname]','$_POST[pw]','$_POST[gender]','$_POST[design]','$_POST[email]','$_POST[phnno]')";
if(!mysql_query($result,$con))
{
	die("error".mysql_error());
}
else 
$msg="Registered Successfully...";

}
unset($_SESSION['token']);
}
$new_token = md5(time(). rand(0,100));
$_SESSION['token']=$new_token;
include("header.php");
?>
<html>
<head>
<title>
Registration Form</title>
<script language="javascript">
function validate()
{
	var x=document.f1.email.value;
    var atpos=x.indexOf("@");
    var dotpos=x.lastIndexOf(".");
if(document.f1.name.value=="" || document.f1.uname.value=="" || document.f1.pw.value=="" || document.f1.confirmpw.value=="" || document.f1.gender.value=="" ||    document.f1.design.value=="" || document.f1.email.value=="" || document.f1.phnno.value=="")
	{
		alert("enter all the fields");
		return false;
	}
	else if(document.f1.name.value=="")
    {
	alert("Enter Admin Name");
	document.f1.name.focus();
	return false;
    }
	else if(document.f1.uname.value=="")
	{
		alert("Enter User Name");
		document.f1.uname.focus();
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
		alert("minimum charaters for password is 8 and maximum character is 15");
		document.f1.pw.focus();

		return false;
	}
	else if(document.f1.confirmpw.value=="")
	{
		alert("Enter Confirm Password");
		document.f1.confirmpw.focus();
		return false;
	}
	 else if(document.f1.pw.value != document.reg.confirmpw.value)
    {
alert("password and confirm password is not matching");
document.f1.confirmpw.value="";
document.f1.pw.focus();
return false;
    }
	else if(document.f1.gender.value=="")
	{
		alert("Enter Gender");
		document.f1.gender.focus();
		return false;
	}
	else if(document.f1.design.value=="")
	{
		alert("Enter desination");
		document.f1.design.focus();
		return false;
	}
	else if(document.f1.email.value=="")
	{
		alert("Enter EmailId");
		document.f1.email.focus();
		return false;
	}
	else if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
    {
       alert("Not a valid e-mail address");
        return false;
    }
	else if(document.f1.phnno.value=="")
	{
		alert("Enter Student Phone Number");
		document.f1.phnno.focus();
		return false;
	}
	else if(document.f1.phnno.value.length<5 || document.f1.phnno.value.length>11 )
  	{
		alert("Not valid number");
		document.f1.phnno.focus();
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
                    	ADMIN REGISTRATION 
                       
                    </div>
                    
                    <div class="post_body">
<center><font size="5"><?php echo $msg;?></font></center>
<form method="post" action="" name="f1">
<table border="1" width="50%">
<input type="hidden" name="token" value="<?= $new_token?>" />
<tr>
<th>Admin Name</th><td><input type="text" name="name"  onKeyPress="ValidateAlpha();"/></td>
</tr>
 <tr>
 <th>User Name</th><td><input type="text" name="uname"  onKeyPress="ValidateAlpha();"/></td>
 </tr>
 <tR>
 <th>Password</th><td><input type="password" name="pw"/></td>
 </tr>
<tr>
<th>Confirm Password</th><td><input type="password" name="Confirmpw"/></td>
</tr>
<tr>
<th>Gender</th><td><input type="radio" name="gender" value="male" checked/>MALE
<input type="radio" name="gender" value="female"/>FEMALE</td>
</tr>
<tr>
<th>Designation</th><td><input type="text" name="design"  onKeyPress="ValidateAlpha();"/></td>
</tr>
<tr>
<th>Email</th><td><input type="email" name="email" onBlur="validateEmail(this);"/></td>
</tr>
<tr>
<th>Phone Number</th><td><input type="number" name="phnno"  onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr><td colspan="2" align="center"><input type="submit" name="submit" value="Register" class="CSSButton" onClick="return validate()"/>
<input type="reset" value="Clear" class="CSSButton"/></td>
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
	include("footer.php");?>
</body>
</html>