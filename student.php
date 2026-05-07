<?php
session_start();
include("sqlcon.php");
$d1=date("Y/m/d");
$UPLOADER="images/";
if(isset($_POST['token']) && ($_POST['token']==$_SESSION['token']))
{
if(isset($_POST["submit"]))
{
$f1=rand().$_FILES["file"]["name"];
$imgpath="{$UPLOADER}{$_FILES['file']['name']}";
move_uploaded_file($_FILES["file"]["tmp_name"],$imgpath);
			
$result="insert into student(regno,name,imag,course_id,semester,contactno,address,date,password) values('$_POST[no]','$_POST[name]','$imgpath','$_POST[course]','$_POST[sem]','$_POST[contno]','$_POST[addr]','$_POST[date]','$_POST[pwd]')";
if(!mysql_query($result,$con))
{
	die("error".mysql_error());
}
else 
$msg="Registered Successfully...";
		
	
}
unset($_SESSION['token']);
}
if(isset($_GET["editid"]))
{
	$res=mysql_query("select * from student where regno='$_GET[editid]'");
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
}
if(isset($_POST["update"]))
{
	if($_FILES["file"]["name"]=="")
	{
		$imgpath=$_POST[img];
	$updt="update student set regno='$_POST[no]',name='$_POST[name]',imag='$imgpath',course_id='$_POST[course]',semester='$_POST[sem]',contactno='$_POST[contno]',address='$_POST[addr]',date='$_POST[date]',password='$_POST[pwd]' where regno='$_POST[no]'";
	if(mysql_query($updt))
	{
		header("Location: viewstudent.php");
	}
	}
	else
	{
		$f1=rand().$_FILES["file"]["name"];
$imgpath="{$UPLOADER}{$_FILES['file']['name']}";
move_uploaded_file($_FILES["file"]["tmp_name"],$imgpath);
		$updt="update student set regno='$_POST[no]',name='$_POST[name]',imag='$imgpath',course_id='$_POST[course]',semester='$_POST[sem]',contactno='$_POST[contno]',address='$_POST[addr]',date='$_POST[date]',password='$_POST[pwd]' where regno='$_POST[no]'";
	if(mysql_query($updt))
	{
		header("Location: viewstudent.php");
	}
	}
	
}
$new_token = md5(time(). rand(0,100));
$_SESSION['token']=$new_token;
include("studentheader.php");
?>
<html>
<head><title>student form</title>
<script language="javascript">
function validate()
{
	if(document.s1.no.value=="" || document.s1.name.value=="" || document.s1.file.value=="" || document.s1.course.value=="" || document.s1.sem.value=="" || document.s1.contno.value=="" || document.s1.date.value=="" || document.s1.addr.value=="" || document.s1.pwd.value=="")
	{
		alert("Enter all the fields");
	}
	if(document.f1.no.value=="")
    {
	alert("Enter Student Register Number");
	document.f1.no.focus();
	return false;
    }
		else if(document.s1.no.value.length<9 || document.f1.no.value.length>12)
	{
		alert("minimum registration number is 8 and maximum number is 12");
		document.s1.no.focus();

		return false;
	}	
	else if(document.f1.name.value=="")
	{
		alert("Enter Student Name");
		document.f1.name.focus();
		return false;
	}
		else if(document.f1.name.value.length<3 )
	{
		alert("Student Name must be Greater than 3 letters");
		document.f1.no.focus();
        return false;
	}
    else if(document.f1.file.value=="")
	{
		alert("Choose Student Image");
		document.f1.file.focus();
		return false;
	}
	else if(document.f1.course.value=="")
	{
		alert("Enter Student Course");
		document.f1.course.focus();
		return false;
	}
	else if(document.f1.sem.value=="")
	{
		alert("Enter Student Semester");
		document.f1.sem.focus();
		return false;
	}
	else if(document.f1.contno.value=="")
	{
		alert("Enter Student Contact Number");
		document.f1.contno.focus();
		return false;
	}
	else if(document.f1.contno.value.length<5 || document.f1.contno.value.length>11 )
  	{
		alert("Not valid number");
		document.f1.contno.focus();
		return false; 
	}
	else if(document.f1.date.value=="")
	{
		alert("Enter date");
		document.f1.date.focus();
		return false;
	}
	else if(document.f1.addr.value=="")
	{
		alert("Enter Student Address");
		document.f1.addr.focus();
		return false;
	}
	else if(document.f1.pwd.value=="")
	{
		alert("Enter Student Password");
		document.f1.pwd.focus();
		return false;
	}
	else if(document.f1.pwd.value.length<8 || document.f1.pwd.value.length>15 )
	{
		alert("minimum charaters for password is 8 and maximum character is 15");
		document.f1.pwd.focus();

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
                    	ADD STUDENT
                       
                    </div>
                    
                    <div class="post_body">
<?php echo $msg;?>
<form method="post" action="" name="f1" enctype="multipart/form-data">
<table width="82%" height="321" border="1" align="center">
<input type="hidden" name="token" value="<?= $new_token?>" />
<input type="hidden" name="img" value="<?php echo $c;?>" />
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
<th>Address:</th><td><textarea name="addr" rows="3" value="<?php echo $g;?>" /></textarea></td>
</tr>
<tr>
<th>Date:</th><td><input type="text" name="date" value="<?php echo date('Y/m/d');?>" readonly /></td>
</tr>
<tr>
<th>password:</th><td><input type="password" name="pwd" value="<?php echo $i;?>" /></td>
</tr>
<?php
if(isset($_GET["editid"]))
{
	?>
<tr><td colspan="2" align="center"><input type="submit" name="update" value="Update Student" onClick="return validate()" class="CSSButton"/>
<input type="reset" value="Clear" class="CSSButton"/></td>
</tr>
<?php
}
else
{
?>
<tr><td colspan="2" align="center"><input type="submit" name="submit" value="Add Student" onClick="return validate()" class="CSSButton"/>
<input type="reset" value="Clear" class="CSSButton"/></td>
</tr>
<?php
}
?>
</table>
</form>


                    </div>
                    
                </div>
    </div> <!-- end of content left -->
  <?php include("sidebar.php");?>
 </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>
</body>
</html>

