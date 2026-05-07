<?php
session_start();
include("sqlcon.php");
$d=date("Y/m/d");
/*$rtdate=mktime(0,0,0,date(m),date(d)+7,date(Y));
$returndate=date("Y/m/d",$rtdate);*/
$res=mysql_query("select * from book where publisher='$_POST[sbpub]'");

if(isset($_POST["request"]))
{
	if(isset($_SESSION["sid"]))
	{
		$result=mysql_query("select * from book_issue where userid='$_SESSION[sid]'");
		$row=mysql_fetch_array($result);
		if(($_POST['bkid'] == $row['bookid']) && ($row['userid'] == $_SESSION['sid']))
		{
			$msg= "You Have Already Requested This Book";
		}
		else if(mysql_num_rows($result)==2 and $row[status]=="Pending")
		{
			$msg="You Have Already Requested 2 Books";
		}
		else
		{
	$res1="insert into book_issue(bookid,userid,requestdate,status,usertype) values('$_POST[bkid]','$_SESSION[sid]','$d','Pending','$_SESSION[usrtype]')";
	if(mysql_query($res1))
	$msg="Book Requested Successfully";
   
	   }
	}
	else
	{
	   header("Location: login.php");
	}

}

		   if($_SESSION['usrtype']=='Student')
		  {
		  include("studentheader.php");
		  }
		  else if($_SESSION['usrtype']=='Staff')
		  {
			   include("staffheader.php");
		  }
		  else
		  include("header.php");
?>
<html>
<head>
<script language="javascript">
function validate()
{
	if(document.f1.sbpub.value=="")
	{
		alert("Enter the field");
	}
	if(document.f1.sbpub.value=="")
    {
	alert("Enter Search by Publisher");
	document.f1.sbpub.focus();
	return false;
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
                    	SEARCH BOOK
                       
                    </div>
                    
                    <div class="post_body">
<center><?php echo $msg;?></center>
<form method="post" action="" name="f1">
<table width="73%" height="108" border="1" align="center">
<tr><td>Search Book by publisher:</td>
<td><input type="text" name="sbpub" /></td>
</tr>
<tr>
<td colspan="2">
<input type="submit" name="submit" value="Search" class="CSSButton" onClick="return validate()"/>
</td>
</tr>
</table>
</form>
<br />
<br />
<br />

<?php if(isset($_POST['submit']))
{
	?><form action="" method="post">
<table width="516" border="1" align="center">
<tr>
<th>Bookname</th>
<th>Isbn</th>
<th>Title</th>
<th>Author</th>
<th>Publisher</th>
<th>Edition</th>
</tr>
<?php
while($row=mysql_fetch_array($res))
{
	echo"<tr>";
	echo "<input type='hidden' name='bkid' value='$row[bookid]'/>"; 
	echo"<td>".$row[bookname]."</td>";
	echo"<td>".$row[isbn]."</td>";
	echo"<td>".$row[title]."</td>";
	echo"<td>".$row[author]."</td>";
	echo"<td>".$row[publisher]."</td>";
	echo"<td>".$row[edition]."</td>";
	if(isset($_SESSION["sid"]))
	{
	echo "<td><input type='submit' name='request' value='Request Book' /></td>";
	}
	echo "</tr>";
	
}
?>
</table>
<?php
}
?>
</form>


              </div>
                    
                </div>

 </div> <!-- end of content left -->
       
          <?php 
		  if($_SESION['usrtype']=='Student')
		  {
		  include("studsidebar.php");
		  }
		  else
		  {
			   include("staffsidebar.php");
		  }
		  ?>
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>
</body>
</html>