<?php
include("../sqlcon.php");

include("adminheader.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Staffhistory</title>
<script language="javascript">
function validate()
{
	if(document.f1.name.value=="")
    {
	alert("Enter Staff name ");
	document.f1.name.focus();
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
                    	STAFF HISTORY
                       
                    </div>
                    
                    <div class="post_body">
<form method="post" action="" name="f1">
<table border="1" width="80%">
<tr>
<th>Enter Staff Name:</th><td><input type="text" name="name" onKeyPress="ValidateAlpha();"/> </td>
</tr>
<br />
<br />
<br />
<br />
<br />
<br />
<tr>
<td colspan="2" align="center"><input type="submit" name="submit" value="serch" onClick="return validate()" class="CSSButton"/></td>
</tr>
</table>
</form>
<br />
<br />
<?php
if(isset($_POST["submit"]))
{
	?>
<table border="1" width="100%">
<tr>
<th>ISBN</th><th>Book Name</th><th>Issue Date</th><th>Due date</th><th>Return Date</th><th>Remark</th>
</tr>
<?php
$res=mysql_query("select * from book_issue where userid='$_POST[name]'");
while($row=mysql_fetch_array($res))
{
	$res1=mysql_query("select * from staff where staff_id='$row[userid]'");
	$row1=mysql_fetch_array($res1);
	$res2=mysql_query("select * from bookreturn where userid='$row[userid]'");
	$row2=mysql_fetch_array($res2);
	$res3=mysql_query("select * from book where bookid='$row[bookid]'");
	$row3=mysql_fetch_array($res3);
	
	
	echo "<tr>";
	echo "<td>".$row1[name]."</td>";
echo "<td>".$row3[isbn]."</td>";
echo "<td>".$row3[bookname]."</td>";
echo "<td>".$row[issuedate]."</td>";
echo "<td>".$row[duedate]."</td>";
echo "<td>".$row1[returndate]."</td>";
echo "</tr>";
}
?>
</table>
<?php
}
?>
             </div>
                    
                </div>

 </div> <!-- end of content left -->
 <?php
 include("../staffsidebar.php");?>
 </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("../footer.php");?>
</body>
</html>