<?php
include("../sqlcon.php");
if(isset($_POST["submit"]))
{
$res1="insert into  penalty(psid,userid,bookid,days,penalty) values('$_POST[ptype]','$_GET[stid]','$_GET[bookid]','$_POST[days]','$_POST[txtpayable]')";
if(mysql_query($res1,$con))
{
	$msg="Fine Added";
}
else 
die("error".mysql_error());
}
include("adminheader.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Fine Form</title>
<script>
function validate()
{    if(document.ad.ptype.value=="" || document.ad.cost.value=="")
     {
		 alert(" Enter all the fields");
		 return false;
	 }
	
	else if(document.ad.ptype.value=="")
	{
		alert("Select number of days");
		document.ad.ptype.focus();
		return false;
	}
	else if(document.ad.cost.value=="")
	{
		alert("Enter Cost");
		document.ad.cost.focus();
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

function show(str)
{
	if (str.length==0)
  { 
  document.getElementById("txtfee").innerHTML="";
    document.getElementById("txtfee1").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }
else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtfee").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","getcost.php?q="+str,true);
xmlhttp.send();
}

</script>
</head>

<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	ADD FINE
                       
                    </div>
                    
                    <div class="post_body">
<center><font size="5"><?php echo $msg;?></font></center>
<form method="post" action="" name="ad">
  <table width="300" border="1" align="center">
  <input type="hidden" name="days" value="<?php echo $_GET[noofdays]; ?>" />
    <tr>
      <th width="100" height="44"> Days : </th>
      <td width="144"><select name="ptype" id="ptype" onchange="show(this.value)">
        <option value="">--Select--</option>
        <?php
$res=mysql_query("select * from penalty_setting where penalty_type='Delay'");
$row=mysql_fetch_array($res);

	$penalty=$row[penalty_type];
	if($_GET[noofdays] == $row[days])
	{
		echo "<option value='$row[psid]'>$row[days]</option>";
	}
	else
	{
		$res1=mysql_query("select * from penalty_setting where penalty_type='Delay'");

		while($row1=mysql_fetch_array($res1))
		{
         echo "<option value='$row1[psid]'>$row1[days]</option>";
		}
	}

?>
      </select></td>
    </tr>
      <td width="100"> Cost : </td>
      <td width="284"><label for="txtpayable"></label>
        <span id="txtfee">
          <input name="txtpayable" type="text" id="txtpayable" readonly="readonly" />
        </span></td>
    </tr>
    
    <tr>
      <td colspan="2" align="center"><input type="submit" name="submit" value="ADD FINE" class="CSSButton" onClick="return validate()"/></td>
    </tr>
  </table>
</form>

 
                    </div>
                    
                </div>

 </div> <!-- end of content left -->
 <?php include("sidebar.php");?>
 </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("../footer.php");?> 
</body>
</html>

``