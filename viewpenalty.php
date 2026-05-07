<?php
include("sqlcon.php");
include("header.php");
?>
<html>
<head>
<title>
view penalty setting form
</title>
</head>
<body>
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	VIEW PENALTY
                       
                    </div>
                    
                    <div class="post_body">
<table border="1" width="50%">
<tr>
<th>penalty_type</th><th>days</th><th>penalty_cost</th>
</tr>
<?php
$result=mysql_query("select * from penalty_setting");
while($row=mysql_fetch_array($result))
{

echo "<tr>";
echo "<td>".$row[1]."</td>";
echo "<td>".$row[2]."</td>";
echo "<td>".$row[3]."</td>";
echo "</tr>";
}
?>

</table>

                    </div>
                    
                </div>

 </div> <!-- end of content left --></div> <!-- end of content -->
    </div> <!-- end of content container -->
</body>
</html>