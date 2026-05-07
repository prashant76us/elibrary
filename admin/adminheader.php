
<?php
session_start();?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>free blog template in HTML CSS format</title>
<meta name="keywords" content="free blog template, blog layout, CSS, HTML" />
<meta name="description" content="free blog website layout, blog template, blog layout which you can apply for any blog CMS" />
<link href="templatemo_style.css" rel="stylesheet" type="text/css" />
<!--  HTML CSS Template Designed by w w w . t e m p l a t e m o . c o m  --> 
<link rel="stylesheet" type="text/css" href="contentslider.css" />
<script type="text/javascript" src="contentslider.js">
/***********************************************
* Featured Content Slider- (c) Dynamic Drive DHTML code library (www.freestudentprojects.com)
* This notice MUST stay intact for legal use
* Visit Dynamic Drive at http://www.freestudentprojects.com/ for this script and 100s more
***********************************************/
</script>
</head>
<body>

	<div id="templatemo_header_panel">
    	<div id="templatemo_header_section">
            <div id="templatemo_title_section">
                <a href="http://www.freestudentprojects.com">E-LIBRARY</a>
			</div>
            
        </div>
    </div> <!-- end of templatemo header panel -->
    
    <div id="templatemo_menu_panel">
    	<div id="templatemo_menu_section">

<?php
if(isset($_SESSION["uid"]))
{
	?>

        <div id="top_nav" class="ddsmoothmenu">
            <ul>
            
                <li><a href="adminprofile.php">My Profile</a></li>
                <li><a href="book.php">Book</a></li>
                <li><a href="student.php">Student</a></li>  
                <li><a href="staff.php">Staff</a></li>
                <li><a href="history.php">History</a></li> 
                <li><a href="changeadmpwd.php">Change Password</a></li>
                <li><a href="logout.php">Logout</a></li>        
            </ul> 
		</div>
<?php }
else
{
	?>
   <div id="top_nav" class="ddsmoothmenu">
 <BR /><center><font style="font-size:18px;"> ADMINISTRATOR LOGIN</font></center>
   </div>
   <?php
}

?>
        </div>
    </div> <!-- end of menu -->

 </div>
                    
                </div>

 </div> <!-- end of content left -->
 
                    </div>
                    
                </div>

 </div> <!-- end of content left -->
        