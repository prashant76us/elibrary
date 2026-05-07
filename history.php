<?php
session_start();
include("sqlcon.php");
include("studentheader.php");
?>
<html>
<head>
<title>
History
</title>
<script language="javascript">
function validate()
{
	if(document.f1.search.value=="")
    {
	alert("Enter Course Name");
	document.f1.search.focus();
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
                    	HISTORY 
                       
                    </div>
                    
                    <div class="post_body">
<form method="post" action="" name="f1">
<table border="1" width="50%">
<tr>
<th>Search by:</th><td><select name="search">
<option value="">--Select--</option>
<option value="returned">Returned Books</option>
<option value="issued">Issued Books</option>
<option value="pending">Pending Books</option>
</select>
</td>
</tr>
<tr>
<td><input type="submit" name="submit" value="search" class="CSSButton" onClick="return validate()"/>
</td>
</tr>
</table>
</form>
<br />
<br />
<br />

<?php
if(isset($_POST["submit"]))
{
	if($_POST["search"]=="returned")
	{
		echo "<table border='1' align='center' width='50%'>
		<tr><th>issueid</th><th>returndate</th>";
		if($_SESSION[usrtype]=="Student")
			{
				echo "<th>Penalty type</th><th>Fine</th>";
			}
		
		
		echo "<th>status</th></tr>";
		$res=mysql_query("select * from bookreturn where userid='$_SESSION[sid]' and  usertype='$_SESSION[usrtype]'");
		while($row=mysql_fetch_array($res))
		{
			$r=mysql_query("select * from penalty where userid='$row[userid]'");
			$rows=mysql_fetch_array($r);
			
			echo "<td>".$row[issueid]."</td>";
			echo "<td>".$row[returndate]."</td>";
			if($_SESSION['usrtype']=="Student")
			{
								$a=mysql_query("select * from penalty_setting where psid='$rows[psid]'");
								$s=mysql_fetch_array($a);
								echo "<td>".$s[penalty_type]."</td>";

				echo "<td>".$rows[penalty]."</td>";
			}
			
			echo "<td>",$row[status]."</td>";
			echo"</tr>";
		}
		echo "</table>";
	}
	
	if($_POST["search"]=="issued")
	{
		echo "<table border='1' align='center' width='50%'>
		<tr><th>bookname</th><th>issuedate</th><th>requestdate</th><th>duedate</th><th>status</th></tr>";
		$res1=mysql_query("select * from book_issue where status='$_POST[search]' and userid='$_SESSION[sid]' and  usertype='$_SESSION[usrtype]'");
		while($row1=mysql_fetch_array($res1))
		{
		   $res3=mysql_query("select * from book where bookid='$row1[bookid]'");
		   $row3=mysql_fetch_array($res3);
		    echo "<td>".$row3[bookname]."</td>";
		    echo "<td>".$row1[issuedate]."</td>";
			echo "<td>".$row1[requestdate]."</td>";
			echo "<td>".$row1[duedate]."</td>";
			echo "<td>",$row1[status]."</td>";
			echo"</tr>";
		}
		echo "</table>";
	}
	if($_POST["search"]=="pending")
	{
		echo "<table border='1' align='center' width='50%'>
		<tr><th>bookname</th><th>requestdate</th><th>status</th></tr>";
		$res2=mysql_query("select * from book_issue where status='$_POST[search]' and userid='$_SESSION[sid]' and  usertype='$_SESSION[usrtype]'");
		while($row2=mysql_fetch_array($res2))
		{
			$res4=mysql_query("select * from book where bookid='$row2[bookid]'");
		   $row4=mysql_fetch_array($res4);
		    echo "<td>".$row4[bookname]."</td>";
		    echo "<td>".$row2[requestdate]."</td>";
			echo "<td>",$row2[status]."</td>";
			echo"</tr>";
		}
		echo "</table>";
	}
	
	
}
?>
 
                    </div>
                    
                </div>

 </div> <!-- end of content left -->
 <?php
 if($_SESSION[usrtype]=="Student")
 {
		include("studsidebar.php");
 }
 else
 include("staffsidebar.php");
 
		?>
 </div> <!-- end of content -->
    </div> <!-- end of content container -->
     <?php
	include("footer.php");?>
</body>
</html>