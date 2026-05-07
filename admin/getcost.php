
<?php
session_start();
include("../sqlcon.php");
$q = ($_GET['q']);
$sql="SELECT * FROM penalty_setting WHERE psid = '$q'";

$result = mysql_query($sql,$con);
while($row = mysql_fetch_array($result))
  {
		echo "<input type='text' name='txtpayable' value='$row[penalty_cost]' id='txtpayable' readonly='readonly'/>";
	echo "<input type='hidden' name='txtfid' value='$row[psid]' id='txtfid' />";
		
  }
  
 

?>
