<?php
session_start();
include("sqlcon.php");



$res=mysql_query("select * from student where regno='$_SESSION[sid]'");
while($row=mysql_fetch_array($res))
{
	$a=$row[regno];
	  $b=$row[name];
	  $c=$row[imag];
	   $d=$row[course_id];
	   $e=$row[semester];
	   $f=$row[contactno];
	   $g=$row[address];
	   $h=$row[date];
	   $i=$row[password];
}

if(isset($_POST["submit"]))
{
	if($_FILES["flle"]["name"]=="")
	{
		$imgpath=$_POST[img];
	}
	else
	{
		$f1=rand().$_FILES["file"]["name"];
       $imgpath="{$UPLOADER}{$_FILES['file']['name']}";
       move_uploaded_file($_FILES["file"]["tmp_name"],$imgpath);
	}
	$updt="update student set regno='$_POST[no]',name='$_POST[name]',imag='$imgpath',course_id='$_POST[course]',semester='$_POST[sem]',contactno='$_POST[contno]',address='$_POST[addr]',date='$_POST[date]',password='$_POST[pwd]' where regno='$_SESSION[sid]'";
if(mysql_query($updt))
{
	echo "Updated Succesfully";
}
}
unset($_SESSION['token']);

$new_token = md5(time(). rand(0,100));
$_SESSION['token']=$new_token;	
include("studentheader.php");
?>
<html>
<head>
<title>
Registration Form</title>
<script language="javascript">
function validate()
{
	if(document.s1.no.value=="" || document.s1.name.value=="" || document.s1.file.value=="" || document.s1.course.value=="" || document.s1.sem.value=="" || document.s1.contno.value=="" || document.s1.date.value=="" || document.s1.addr.value=="" || document.s1.pwd.value=="")
	{
		alert("Enter all the fields");
		return false;
	}
	else if(document.s1.no.value=="")
    {
	alert("Enter Student Register Number");
	document.s1.no.focus();
	return false;
    }
		else if(document.s1.no.value.length<10)
	{
		alert("Register number should have 10 numbers");
		document.s1.no.focus();

		return false;
	}
	else if(document.s1.name.value=="")
	{
		alert("Enter Student Name");
		document.s1.name.focus();
		return false;
	}
	else if(document.s1.name.value.length<3)
	{
		alert("Student Name is Greater Than Three Letters");
		document.s1.name.focus();
		return false;
	}
	else if(document.s1.file.value=="")
	{
		alert("Choose Student Image");
		document.s1.file.focus();
		return false;
	}
	else if(document.s1.course.value=="")
	{
		alert("Enter Student course");
		document.s1.course.focus();
		return false;
	}
	else if(document.s1.sem.value=="")
	{
		alert("Enter Student Semester");
		document.s1.sem.focus();
		return false;
	}
	else if(document.s1.contno.value=="")
	{
		alert("Enter Student Contact Number");
		document.s1.contno.focus();
		return false;
	}
	else if(document.s1.contno.value.length<5 || document.s1.contno.value.length>11 )
  	{
		alert("Not valid number");
		document.s1.contno.focus();
		return false; 
	}
	
	else if(document.s1.date.value=="")
	{
		alert("Enter date");
		document.s1.date.focus();
		return false;
	}
	else if(document.s1.addr.value=="")
	{
		alert("Enter Student Address");
		document.s1.addr.focus();
		return false;
	}
	else if(document.s1.pwd.value=="")
	{
		alert("Enter Student Password");
		document.s1.pwd.focus();
		return false;
	}
	else if(document.s1.pwd.value.length<8 || document.s1.pwd.value.length>15 )
	{
		alert("minimum charaters for password is 8 and maximum character is 15");
		document.s1.pwd.focus();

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
<form method="post" action="" name="s1">
<center><table border="1" width="76%">
<input type="hidden" name="img" value="<?php echo $c;?>" />
<input type="hidden" name="token" value="<?= $new_token?>" />
<tr>
<th width="46%">Register no:</th><td width="54%"><input type="text" name="no"  value="<?php echo $a;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Name:</th><td><input type="text" name="name" value="<?php echo $b;?>" onKeyPress="ValidateAlpha();" /></td>
</tr>
<tr>
<th>Image:</th><td><input type="file" name="file" /></td>
</tr>
<tr>
<th>Course:</th><td><select name="course">
<option value="">--Select--</option>
<?php
$res1=mysql_query("select * from course");
while($row=mysql_fetch_array($res1))
{
	if($d==$row['course_id'])
	{
		echo "<option value='$row[course_id]' selected>$row[course_name]</option>";
	}
	else
echo "<option value='$row[course_id]'>$row[course_name]</option>";
}
?>
</select>

</td>
</tr>
<tr>
<th>Semester:</th><td><input type="text" name="sem" value="<?php echo $e;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Contact no:</th><td><input type="number" name="contno" value="<?php echo $f;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Address:</th><td><textarea name="addr" rows="3"/><?php echo $g;?> </textarea></td>
</tr>
<tr>
<th>Date:</th><td><input type="text" name="date" value="<?php echo date('Y/m/d');?>" readonly onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>password:</th><td><input type="password" name="pwd" value="<?php echo $i;?>" /></td>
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
		include("studsidebar.php");
		?>
		       
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>
</body>
</html>
