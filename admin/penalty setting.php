<?php
session_start();
include("../sqlcon.php");
if(isset($_POST["submit"]))
{
$result="insert into penalty_setting(penalty_type,penalty_cost) values('$_POST[ptype]','$_POST[cost]')";
if(mysql_query($result,$con))
{
$msg="Added Successfully...";
}
else 
echo "error".mysql_error();

}
include("adminheader.php");
?>

<html>
<head>
<title>Penalty Setting Form</title>
<script language="javascript">
function validate()
{
	if(document.p1.ptype.value=="" || document.p1.ptype.value=="")
	{
		alert("Enter all the fields");
		return false;
	}
	else if(document.p1.ptype.value=="")
    {
	alert("Select Penalty Type");
	document.p1.ptype.focus();
	return false;
    }
	else if(document.p1.cost.value=="")
	{
		alert("Enter Penalty Cost");
		document.p1.cost.focus();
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
                    	ADD PENALTY SETTING 
                       
                    </div>
                    
                    <div class="post_body">
<form method="post" action="" name="p1">
<table border="1" width="50%">
<tr>
<th>Penalty type:</th><td><select name="ptype">
<option value="">--Select--</option>
<option value="Damage">Damage</option>
<option value="Lost">Lost</option>
</select>
</td>
</tr>
<tr>
<th>Cost:</th><td><input type="text" name="cost" onKeyPress="return isNumberKey(event)" /></td>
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
<tr><td colspan="2" align="center"><input type="submit" name="submit" class="CSSButton" onClick="return validate()"/>
<input type="reset" value="Clear" class="CSSButton"/></td></tr>
<?php
}
?>
</table>
</form>
<center><font size="5"><?php echo $msg;?></font></center>

                    </div>
                    
                </div>

 </div> <!-- end of content left -->
        <?php
		include("sidebar.php");
		?>
		       
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("../footer.php");?>
</body>
</html>