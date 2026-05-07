<?php
session_start();
include("sqlcon.php");
$d=date("Y/m/d");
/*$rtdate=mktime(0,0,0,date(m),date(d)+7,date(Y));
$returndate=date("Y/m/d",$rtdate);*/
$res=mysql_query("select * from book where title='$_POST[sbook]'");

if(isset($_POST["request"]))
{
	if(isset($_SESSION["sid"]))
	{
		$result=mysql_query("select * from book_issue where userid='$_SESSION[sid]'");
		$row=mysql_fetch_array($result);
		if(($_POST['bkid'] == $row['bookid']) && ($row['userid'] == $_SESSION['sid']))
		{
			$msg= "you have already requested this book";
		}
		else
		{
	$res1="insert into book_issue(bookid,userid,requestdate,status) values('$_POST[bkid]','$_SESSION[sid]','$d','Pending')";
	if(mysql_query($res1))
	$msg="Book Requested Successfully";
   
	   }
	}
	else
	{
	   header("Location: login.php");
	}
}
?>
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
            <a href="http://www.freestudentprojects.com"><a href="http://www.freestudentprojects.com">E-LIBRARY</a></a>
		  </div>
           
        </div>
    </div> <!-- end of templatemo header panel -->
    
    <div id="templatemo_menu_panel">
    	<div id="templatemo_menu_section">
            <ul>
                <li><a href="index.php"  class="current">Home</a></li>
                
                <li><a href="about.php">About</a></li> 
                <li><a href="contact.php">Contact</a></li> 
                <li><a href="search.php">Search Book</a></li>
           
                <li><a href="login.php">Login</a></li>                    
            </ul> 
		</div>
    </div> <!-- end of menu -->
    <div id="templatemo_content_container">
      <div id="templatemo_content">
        <div id="templatemo_content_left">
          <div class="templatemo_post">
            <h1>Learn and Live...............</h1>
            <div id="slider2" class="sliderwrapper">
              <div class="contentdiv"><img src="images/library00.jpg" alt="image" width="125%" height="115%"/></div>
              <div class="contentdiv"><img src="images/library0.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library1.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library2.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library3.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library4.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library5.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library6.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library7.jpg" alt="image" width="100%" height="100%"/></div>
              <div class="contentdiv"><img src="images/library8.jpg" alt="image" width="100%" height="100%"/></div>
            </div>
            <div id="paginate-slider2" class="pagination"></div>
            <script type="text/javascript">
                    
                    featuredcontentslider.init({
                    id: "slider2",  //id of main slider DIV
                    contentsource: ["inline", ""],  //Valid values: ["inline", ""] or ["ajax", "path_to_file"]
                    toc: "markup",  //Valid values: "#increment", "markup", ["label1", "label2", etc]
                    nextprev: ["Previous", "Next"],  //labels for "prev" and "next" links. Set to "" to hide.
                    revealtype: "click", //Behavior of pagination links to reveal the slides: "click" or "mouseover"
                    enablefade: [true, 0.2],  //[true/false, fadedegree]
                    autorotate: [true, 3000],  //[true/false, pausetime]
                    onChange: function(previndex, curindex){  //event handler fired whenever script changes slide
                    //previndex holds index of last slide viewed b4 current (1=1st slide, 2nd=2nd etc)
                    //curindex holds index of currently shown slide (1=1st slide, 2nd=2nd etc)
                    }
                    })
            
           			 </script>
          </div>
          <!-- end of one post -->
          <div class="templatemo_post">
            <div class="post_title">Search book
              <div class="post_info"></div>
            </div>
            <div class="post_body">
            <form method="post" action="">

<table width="73%" height="108" border="1" align="center">
<center><font size="5"><?php echo $msg;?></font></center>
<tr><th>Search Book by title:</th>
<td><input type="text" name="sbook" /></td>
</tr>
<tr>
<th colspan="2">
<input type="submit" name="submit" value="Search" class="CSSButton"/>
</th>
</tr>
</table>
</form>
<br />
<br />
<br />
<?php if(isset($_POST[submit]))
{
	?>
<form action="" method="post">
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
	echo "<td><input type='submit' name='request' value='Request Book' /></td>";
	
}
?>
</table>
<?php
}
?>
</form>

            </div>
            <div class="post_comment"></div>
          </div>
          <!-- end of post two -->
        </div>
        <!-- end of content left -->
        <div id="templatemo_content_right">
         
          <div class="templatemo_right_section">
            <h2>BOOKS</h2>
            
            <ul>
            <?php 
			$r=mysql_query("select * from book_category");
			while($row=mysql_fetch_array($r))
			{
			?>
              <li><a href=""><?php echo $row[bookcat_name];?></a></li>
              <?php
			}
			?>
            </ul>
          </div>
          
          
        </div>
        <!-- end of right content -->
      </div>
      <!-- end of content -->
    </div>
    <!-- end of content container -->


    <div id="templatemo_footer_panel">
    	<div id="templatemo_footer_section">
			Copyright © 2024 <a href="#">Your Blog Name</a> | Designed by <a title="Free CSS Templates" href="http://www.templatemo.com" rel="nofollow" target="_blank">Free CSS Templates</a>
        </div>
    </div>

<script src='http://ajax.googleapis.com/ajax/libs/jquery/1.3.1/jquery.min.js'></script>
<script type='text/javascript' src='js/logging.js'></script>
</body>
</html>