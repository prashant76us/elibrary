<?php
session_start();
include("sqlcon.php");
if($_SESSION["usrtype"]=="Student")
{
	include("studentheader.php");
}
else if( $_SESSION["usrtype"]=="Staff")
{
	include("staffheader.php");
}
else
include("header.php");
?>
    
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	SEARCH
                       
                    </div>
                    
                    <div class="post_body">
              
          
					<ul>
                        <li><a href="searchby.php">Search Book</a></li>
                        <li><a href="searchauthor.php" > Search author</a></li>
                        <li><a href="searchbookname.php" >Search Bookname</a></li>
                        <li><a href="searchpublisher.php" >Search Publisher</a></li>
                        </ul>
                    
   </div>
                    
                </div>

 </div> <!-- end of content left -->
      <?php
	  ?>
		       
	    </div> <!-- end of content -->
    </div> <!-- end of content container -->
    <?php
	include("footer.php");?>