<?php
session_start();
include("sqlcon.php");
if(isset($_POST["submit"]))
{
	if($_POST[usrtype] == "Student")
	{
     $result=mysql_query("select * from student where regno='$_POST[name]'and password='$_POST[pw]'");
	 if(mysql_num_rows($result) == 1)
	 {
		 $row=mysql_fetch_array($result);
		 $_SESSION["sid"]=$_POST["name"];
		 	 $_SESSION["usrtype"]="Student";
			 $_SESSION['name']=$row[name];
			 $_SESSION[img]=$row[imag];
		header("Location: mainpage.php");
	 }
	}
	 else if($_POST[usrtype] == "Staff")
	{
     $result=mysql_query("select * from staff where login_id='$_POST[name]'and password='$_POST[pw]'");
	 if(mysql_num_rows($result) == 1)
	 {
		 $row=mysql_fetch_array($result);
		 $_SESSION["sid"]=$_POST["name"];
		 $_SESSION["usrtype"]="Staff";
		  $_SESSION['name']=$row[name];
		header("Location: staffmainpage.php");
	 }
	}
	
	 else
	 echo "Invalid username or password";
	
}
include("header.php");
?>

<html>
<head>
<title>Login</title>
</head>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	LOGIN
                       
                    </div>
                    
                    <div class="post_body">
<form name="f1" action="" method="post">
<table width="400" height="153" border=1>
<tr>
<th align="center">User Type:</th><td align="center"><select name="usrtype">
<option value="">--Select--</option>
<option value="Student">Student</option>
<option value="Staff">Staff</option>
</select>
</td>
  <tr>
<td align="center">User name</td>
<th align="center"><input type="text" name="name" />
</th></tr>
<tr>
<td align="center">Password</td>
<th align="center"><input type="password" name="pw" />
</th></tr>
<tr>
<td colspan=2 align="center"><input type="submit" align="center" name="submit" value="login" class="CSSButton"/></td>
</tr>
<tr>
<th colspan="2" align="center"><a href="forgotpassword.php">Forget Password? Click Here</a></th></tr>
</table>
</form>
                    </div>
                    
                </div>

 </div> <!-- end of content left -->
        <div id="templatemo_content_right">
          <div class="templatemo_right_section">
           
            <img src="images/user.jpg" width="150" height="200"/>
          </div>
          </div>
		       
	    </div> <!-- end of content -->
        
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>
</body>
</html>