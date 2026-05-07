<?php
session_start();
include("sqlcon.php");
if(isset($_POST["submit"]))
{
	$ins="insert into course(course_name,call_no,status) values('$_POST[course]','$_POST[cno]','$_POST[status]')";
if(mysql_query($ins,$con))
{
$msg="Course added Successfully...";	
}
else
$msg= "error";
}
if(isset($_GET["editid"]))
{
	$sql=mysql_query("select * from course where course_id='$_GET[editid]'");
	while($row=mysql_fetch_array($sql))
	{
	  $a=$row[0];
	  $b=$row[1];
	  $c=$row[2];
	  $d=$row[3];
	}
}
if(isset($_POST["update"]))
{
	$updt="update course set course_name='$_POST[course]',call_no='$_POST[cno]',status='$_POST[status]' where course_id='$_POST[cid]'";
	if(mysql_query($updt))
	{
		header("Location: viewcourse.php");
	}
	else
	die(mysql_error());
}
include("header.php");
?>
<html>
<head>
<title>course form</title>
<script language="javascript">
function validate()
{
	if(document.f1.course.value=="" || document.f1.cno.value=="" || document.f1.status.value=="")
	{
		alert("Enter all the fields");
		return false;
	}
	else if(document.f1.course.value=="")
    {
	alert("Enter Course Name");
	document.f1.course.focus();
	return false;
    }
	else if(document.f1.cno.value=="")
	{
		alert("Enter Call No");
		document.f1.cno.focus();
		return false;
	}
	else if(document.f1.status.value=="")
	{
		alert("Select Course Status");
		document.f1.status.focus();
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
                    	ADD COURSE 
                       
                    </div>
                    
                    <div class="post_body">
<form method="post" action="" name="f1">
<center><font size="5"><?php echo $msg;?></font></center>
<table width="373" height="183" border="1" align="center">
<input type="hidden" name="cid" value="<?php echo $a;?>" />

<tr>
<th width="169">Course_name:</th><td width="160"><input type="text" name="course" value="<?php echo $b;?>" /></td>
</tr>
<tr>
<th>Call_no:</th><td><input type="text" name="cno" value="<?php echo $c;?>" /></td>
</tr>
<tr>
<th>Status:</th><td><select name="status">
<option value="">--Select--</option>
<option value="Available"
<?php
if($d=="Available")
{
	echo "selected";
}
?>
>Available</option>
<option value="Not Available"
<?php
if($d=="Not Available")
{
	echo "selected";
}
?>
>Not Available</option>
</select>
</td>
</tr>

<?php
if(isset($_GET["editid"]))
{
	?>
<tr><td colspan="2" align="center"><input type="submit" name="update" value="Update" class="CSSButton" onClick="return validate()"/>
<input type="reset" value="Clear" class="CSSButton"/></td></tr>
</tr>
<?php
}
else
{
?>
<tr><td colspan="2" align="center"><input type="submit"  class="CSSButton" name="submit" onClick="return validate()"/>
<input type="reset" value="Clear" class="CSSButton"/></td></tr>
<?php
}
?>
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