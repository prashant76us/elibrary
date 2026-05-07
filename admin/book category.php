<?php
session_start();
include("../sqlcon.php");
if(isset($_POST["submit"]))
{
	$ins="insert into book_category(bookcat_name,status) values('$_POST[bkcat]','$_POST[status]')";
if(!mysql_query($ins,$con))
{
		die("error".mysql_error());
}
else 
$msg="Added Successfully...";
}

include("adminheader.php");
?>
<html>
<head>
<script language="javascript">
function validate()
{
	if(document.f1.bkcat.value=="" || document.f1.status.value=="")
	{
		alert("Enter all the fields");
		return false;
	}
	else if(document.f1.bkcat.value=="")
    {
	alert("Enter Book Category");
	document.f1.bkcat.focus();
	return false;
    }
	else if(document.f1.status.value=="")
	{
		alert("Enter Book Category Status");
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
                    	ADD BOOK CATEGORY
                       
                    </div>
                    
                    <div class="post_body">
<center><font size="5"><?php echo $msg;?></font></center>
<form method="post" action="" name="f1">
<table width="73%" height="108" border="1" align="center">
<tr>
<th width="53%">Book Category:</th><td width="47%"><input type="text" name="bkcat" onKeyPress="ValidateAlpha();" /></td>
</tr>
<tr>
<th>Status:</th><td><select name="status">
<option value="">--select--</option>
<option value="available">Available</option>
<option value="not available">Not Available</option>
</select>
</td>
<tr>
<th colspan="2" align="center">
<input type="submit" name="submit" class="CSSButton" onClick="return validate()">
</th>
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
		include("../footer.php");
		?>
</body>
</html>