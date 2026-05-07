<?php
session_start();


	session_destroy();
	$msg="logged out successfully";
	header("Location: index.php");


?>
<html><body>
<form></form>
<center><?php echo $msg;?></center>
</body></html>

      