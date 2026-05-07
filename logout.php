<?php
session_start();


	session_destroy();
	$msg= "logged out successfully";
	header("Location: login.php");


?>
<html><body>
<form></form>
<center><font size="5"><?php echo $msg;?></font></center>
</body></html>

      