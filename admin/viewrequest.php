<?php
session_start();
include("../sqlcon.php");
include("adminheader.php");
?>
<html>
<head>
<title>view request form</title>
<script language="javascript">
function validate()
{
	if(document.f1.usertype.value=="")
	{
		alert("Select the field");
	}
	if(document.f1.usertype.value=="")
    {
	alert("Select the user type");
	document.f1.usertype.focus();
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
<div id="templatemo_content_container" >
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    VIEW REQUEST
                       
                    </div>
                    
                    <div class="post_body">
<form action="" method="post" name="f1">
<table border="1" width="60%" align="center">
<tr>
<th>Select the user type:</th>
<td><select name="usertype">
<option value="">--Select--</option>
<option value="Student">Student</option>
<option value="Staff">Staff</option>
</select>
</td>
</tr>
<tr><th colspan="2" align="center"><input type="submit" name="submit" value="Search" class="CSSButton" onClick="return validate()"/></th></tr>
</table>
</form>
<br />
<br />
<br />
<?php
if(isset($_POST["usertype"]))
{
	?>
<table border="1" width="86%" height="60" >
<tr>
<th>Student Regno</th><th>Book name</th><th>ISBN</th><th>Title</th><th>Author</th><th>Requested Date</th><th>Status</th><th></th>
</tr>
<?php
$result=mysql_query("select * from book_issue where status='Pending' and usertype='$_POST[usertype]'");
while($row=mysql_fetch_array($result))
{
	$result1=mysql_query("select * from book where bookid='$row[bookid]'");
	$row1=mysql_fetch_array($result1);
echo "<tr>";
echo "<td>".$row[2]."</td>";
echo "<td>".$row1[bookname]."</td>";
echo "<td>".$row1[isbn]."</td>";
echo "<td>".$row1[title]."</td>";
echo "<td>".$row1[author]."</td>";
echo "<td>".$row[4]."</td>";
echo "<td>".$row[6]."</td>";
if($_POST["usertype"]=="Student")
{
echo "<td><a href='issuebook.php?id=$row[0]'>Issue Book</a></td>";
}
else
{
echo "<td><a href='staffissuebook.php?id=$row[0]'>Issue Book</a></td>";
}
echo "</tr>";
}
echo "</table>";
}
?>
</table>
           </div>
                    
              </div>

 </div> <!-- end of content left -->
        </div>
        </div>
        
            
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
<?php
	include("../footer.php");?>
</body>
</html>