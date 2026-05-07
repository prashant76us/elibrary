<?php
include("sqlcon.php");
include("header.php");
?>
    
<div id="templatemo_content_container">
        <div id="templatemo_content">
            <div id="templatemo_content_left">
            <div class="templatemo_post">
                    <div class="post_title">
                    	CONTACT US
                       
                    </div>
                    
                    <div class="post_body">
              
  <form method="post" name="contact" action="#">
          <label for="author">Name:</label> <input name="author" type="text" class="input_field" id="author" maxlength="60" />
          <div class="cleaner_h10"></div>
                            
  <label for="email">Email:</label> <input name="email" type="text" class="input_field" id="email" maxlength="60" />
           <div class="cleaner_h10"></div>
                            
  <label for="subject">Subject:</label> <input name="subject" type="text" class="input_field" id="subject" maxlength="60" />
           <div class="cleaner_h10"></div>

  <label for="text">Message:</label> <textarea id="text" name="text" rows="0" cols="0" class="required"></textarea>
           <div class="cleaner_h10"></div>
           <div class="cleaner_h10"></div>
                        
         <input type="submit" class="CSSButton" name="submit" id="submit" value="Send"  />
         <input type="reset" class="CSSButton" name="reset" id="reset" value="Reset" />
                   
                    
                    </form>
    
                </div>
               
            </div>
            
            <div class="col_w420 float_r" id="map">
            	<h3>Map</h3>
                <a href="images/map_big.jpg" title="Where We Are" rel="lightbox">
                    <img src="images/map_thumb.jpg" alt="Map" />
                </a>

				<div class="cleaner h30"></div>
                                
                <h3>Mailing Address</h3>
                <h6><strong>College Name:<br /></strong> 
                carmel college <br />
                      modankap  <br />
                      bantwal t.q <br />
                      574219    <br />
                <br />
                 Tel: 08255-232444<br />
                 Fax: 022-055-0660<br />
          </h6>
          </div>
            
            <div class="cleaner"></div>
		</div>
        
        <div class="cleaner"></div>
    </div> <!-- end of main -->
    </div>
    
    <?php
include("footer.php");
?>