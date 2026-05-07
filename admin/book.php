<?php
session_start();
include("../sqlcon.php");
$d1=date("Y/m/d");
$result=mysql_query("select * from book_category");
$res1=mysql_query("select * from course");
if(isset($_POST['token']) && ($_POST['token']==$_SESSION['token']))
{
	if(isset($_POST["submit"]))
	{
$result="insert into book(bookcat_id,bookname,isbn,title,author,publisher,yr_of_publ,edition,book_code,course_id,cost,noofcopies,dateofentry,status) values('$_POST[cid]','$_POST[bname]','$_POST[isbn]','$_POST[title]','$_POST[autr]','$_POST[publish]','$_POST[yr]','$_POST[edit]','$_POST[bcode]','$_POST[courseid]','$_POST[cost]','$_POST[num]','$_POST[doe]','$_POST[status]')";
if(!mysql_query($result,$con))
{
	die("error".mysql_error());
}
else 
$msg="Book Added Successfully...";
	}
unset($_SESSION['token']);
}
if(isset($_GET["editid"]))
{
	$res=mysql_query("select * from book where bookid='$_GET[editid]'");
	while($row=mysql_fetch_array($res))
	{
	  $a=$row[0];
	  $b=$row[1];
	  $c=$row[2];
	   $d=$row[3];
	   $e=$row[4];
	   $f=$row[5];
	   $g=$row[6];
	   $h=$row[7];
	   $i=$row[8];
	   $j=$row[9];
	   $k=$row[10];
	   $l=$row[11];
	   $m=$row[12];
	   $n=$row[13];
	   $o=$row[14];
	}
}
if(isset($_POST["update"]))
{
	$updt="update book set bookcat_id='$_POST[cid]',bookname='$_POST[bname]',isbn='$_POST[isbn]',title='$_POST[title]',author='$_POST[autr]',publisher='$_POST[publish]',yr_of_publ='$_POST[yr]',edition='$_POST[edit]',book_code='$_POST[bcode]',course_id='$_POST[courseid]',cost='$_POST[cost]',noofcopies='$_POST[num]',dateofentry='$_POST[doe]',status='$_POST[status]' where bookid='$_POST[bkid]'";
	if(mysql_query($updt))
	{
		header("Location: viewbook.php");
	}
	else
	die(mysql_error());
}

$new_token = md5(time(). rand(0,100));
$_SESSION['token']=$new_token;
include("adminheader.php");
?>
	
<html>
<head><title>Book Form</title>
<script language="javascript">
function validate()
{
	if(document.f1.cid.value=="" || document.f1.bname.value=="" || document.f1.isbn.value=="" || document.f1.title.value=="" || document.f1.autr.value=="" || document.f1.publish.value=="" && document.f1.yr.value=="" && document.f1.edit.value=="" && document.f1.bcode.value=="" && document.f1.course.value=="" && document.f1.cost.value=="" || document.f1.num.value=="" || document.f1.doe.value=="" || document.f1.status.value=="")
	{
     alert("Enter all the fileds");
	 return false;
	}
	else if(document.f1.cid.value=="")
    {
	    alert("Select Book Category");
	    document.f1.cid.focus();
	    return false;
    }
	else if(document.f1.bname.value=="")
    {
	    alert("Enter Book Name");
	    document.f1.bname.focus();
	    return false;
    }
	else if(document.f1.isbn.value=="")
	{
		alert("Enter Book Isbn");
		document.f1.isbn.focus();
		return false;
	}
	else if(document.f1.isbn.value.length<4 || document.f1.isbn.value.length>4 )
	{
		alert("Length must be 4  characters");
		document.f1.isbn.focus();
		return false;
	}
	else if(document.f1.title.value=="")
	{
		alert("Enter book Title");
		document.f1.title.focus();
		return false;
	}
	else if(document.f1.autr.value=="")
	{
		alert("Enter Book Author");
		document.f1.autr.focus();
		return false;
	}
	else if(document.f1.publish.value=="")
	{
		alert("Enter book Publisher");
		document.f1.publish.focus();
		return false;
	}
	else if(document.f1.yr.value=="")
	{
		alert("Enter Year Of Publication");
		document.f1.yr.focus();
		return false;
	}
	else if(document.f1.yr.value.length>1950 )
	{
		alert("Year must not be less than 1950");
		document.f1.yr.focus();
		return false;
	}
	else if(document.f1.edit.value=="")
	{
		alert("Enter Book Edition");
		document.f1.edit.focus();
		return false;
	}
	else if(document.f1.bcode.value=="")
	{
		alert("Enter Book Code");
		document.f1.bcode.focus();
		return false;
	}
	else if(document.f1.bcode.value.length<4 || document.f1.bcode.value.length>4 )
	{
		alert("Length must be 4  characters");
		document.f1.bcode.focus();
		return false;
	}
	else if(document.f1.course.value=="")
	{
		alert("Select Course");
		document.f1.course.focus();
		return false;
	}
	else if(document.f1.cost.value=="")
	{
		alert("Enter Book Cost");
		document.f1.cost.focus();
		return false;
	}
	
	else if(document.f1.cost.value==0)
	 {
    alert("Cost cannot be zero");
	document.f1.cost.focus();
	return false;
     }
	else if(document.f1.num.value=="")
	{
		alert("Enter Number Of Copies");
		document.f1.num.focus();
		return false;
	}
	else if(document.f1.doe.value=="")
	{
		alert("Enter Date Of Entry");
		document.f1.doe.focus();
		return false;
	}
	else if(document.f1.status.value=="")
	{
		alert("Select Book Status");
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
			
	  else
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
                    	ADD BOOK 
                       
                    </div>
                    
                    <div class="post_body">
<center><font size="5"><?php echo $msg;?></font></center>
<form method="post" action="" name="f1">
<table border="1" width="72%" align="center">
<input type="hidden" name="token" value="<?= $new_token?>" />
<input type="hidden" name="bkid" value="<?php echo $a;?>" />
<tr>
<th>Book category:</th><td><select name="cid">
<option value="">--select--</option>
<?php
while($row=mysql_fetch_array($result))
{
	if($b==$row[0])
	{
			echo "<option value='$row[0]' selected>$row[1]</option>";
	}
	else
	echo "<option value='$row[0]'>$row[1]</option>";
}
?>
</select>
</td>
</tr>

<tr>
<th>Book name:</th><td><input type="text" name="bname" value="<?php echo $c;?>" onKeyPress="ValidateAlpha();" /></td>
</tr>
<tr>
<th>Isbn:</th><td><input type="text" name="isbn" value="<?php echo $d;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Title:</th><td><input type="text" name="title" value="<?php echo $e;?>" onKeyPress="ValidateAlpha();" /></td>
</tr>
<tr>
<th>Author:</th><td><input type="text" name="autr" value="<?php echo $f;?>" onKeyPress="ValidateAlpha();" /></td>
</tr>
<tr>
<th>Publisher:</th><td><input type="text" name="publish" value="<?php echo $g;?>" onKeyPress="ValidateAlpha();" /></td>
</tr>
<tr>
<th>Year of publication:</th><td><input type="text" name="yr" value="<?php echo $h;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Edition:</th><td><input type="text" name="edit" value="<?php echo $i;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Book code:</th><td><input type="text" name="bcode" value="<?php echo $j;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Course:</th><td>
<select name="courseid">
<option value="">--Select--</option>
<?php
$res1=mysql_query("select * from course");
while($row=mysql_fetch_array($res1))
{
	if($k==$row['course_id'])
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
<th>Cost:</th><td><input type="text" name="cost" value="<?php echo $l;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Number of copies:</th><td><input type="number" name="num" value="<?php echo $m;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Date of entry:</th><td><input type="date" name="doe" value="<?php echo $n;?>" onKeyPress="return isNumberKey(event)"/></td>
</tr>
<tr>
<th>Status:</th><td><select name="status">
<option value="">--Select--</option>
<option value="Available"
<?php
if($o=="Available")
{
	echo "selected";
}
?>
>Available</option>
<option value="Not Available"
<?php 
if($o=="Not Available")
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
<input type="reset" value="Clear" class="CSSButton"/></td>
</tr>
<?php
}
else
{
?>
<tr><td colspan="2" align="center"><input type="submit" name="submit" value="Add Book" class="CSSButton" onClick="return validate()"/>
<input type="reset" value="Clear" class="CSSButton"/></td>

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
    <?php include("../footer.php");?>
</body>
</html>
