<?php
include("../sqlcon.php");
if(isset($_POST["submit"]))
{
$r="insert into penalty(userid,psid)values('$_POST[regno]','$_POST[ptype]')";
if(mysql_query($r,$con))
{
	$msg="penalty added";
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
<title>Untitled Document</title>
<script language="javascript">
function validate()
{
	if(document.f1.regno.value=="" || document.f1.ptype.value=="" || document.f1.txtpayable.value=="")
	{
		alert("Select all the fileds");
		return false;
	}
	else if(document.f1.regno.value=="")
    {
	alert("Select Registration number");
	document.f1.regno.focus();
	return false;
    }
	else if(document.f1.ptype.value=="")
	{
		alert("Select Penalty Type");
		document.f1.ptype.focus();
		return false;
	}
	else if(document.f1.txtpayable.value=="")
	{
		alert("Enter Cost");
		document.f1.txtpayable.focus();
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
<script>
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
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	ADD PENALTY
                       
                    </div>
                    
                    <div class="post_body">

<center><font size="5"><?php echo $msg;?></font></center>
<form method="post" action="" name="f1">
<table width="100%" border="1">
  <tr>
  <th>Registration Number:</th>
  <td><select name="regno">
  <option value="">--select--</option>
  <?php
  $rg=mysql_query("select * from student");
  while($row=mysql_fetch_array($rg))
  {
	  echo "<option value='$row[regno]'>$row[regno]</option>";
  }
  ?>
  </select>
  </td> 
    <tr>
      <th width="60" height="30">Penalty type:</th>
      <td width="144"><select name="ptype" id="ptype" onchange="show(this.value)">
        <option value="">--Select--</option>
        <?php
$res=mysql_query("select * from penalty_setting where penalty_type!='Delay' ");
while($row=mysql_fetch_array($res))
{
	$penalty=$row[penalty_type];
echo "<option value='$row[psid]'>$row[penalty_type]</option>";
}
?>
      </select></td>
    </tr>
      <td width="61">Cost</td>
      <td width="284"><label for="txtpayable"></label>
        <span id="txtfee">
          <input name="txtpayable" type="text" id="txtpayable" readonly="readonly" onKeyPress="return isNumberKey(event)"/>
        </span></td>
    </tr>
    
    <tr>
      <td colspan="2" align="center"><input type="submit" name="submit" value="Add Penalty" class="CSSButton" onClick="return validate()"/></td>
    </tr>
  </table>
</form>
</div>
</div>
</div>
</div>
</div>
<?php include("../footer.php");?>

</body>
</html>