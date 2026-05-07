<?php 
session_start();
include("sqlcon.php");
include("header.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Home Form</title>
</head>

<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	HOME PAGE 
                       
                    </div>
                    
                    <div class="post_body">
<?php
if(isset($_SESSION["sid"]))
{?>
<a href="addbooks.php">Add Book</a>
<a href="student.php">Student</a>
<a href="logout.php">logout</a>
<?php
}
?>

                    </div>
                    
              </div>

 </div> <!-- end of content left -->
 <?php
		include("sidebar.php");
		?>
 </div> <!-- end of content -->
</div> <!-- end of content container -->
     <?php
	include("footer.php");?>
</body>
</html>