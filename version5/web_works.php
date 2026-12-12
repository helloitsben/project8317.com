<?php

/*******************************************************************
/ the meat haha
/
/ programmed by ben
/
/ update the web documents here.
/
********************************************************************/

switch($_GET['id']) { 
	default: 
		include('blank.php');
		
	break; case "phazeone": 
	  include('web_phazeone.php'); 
	
	break; case "flaggies99": 
	  include('web_flaggies99.php'); 
     
	break; case "v1": 
	  include('web_v1.php'); 
	  
  	break; case "v2": 
	  include('web_v2.php'); 
	  
  	break; case "v3": 
	  include('web_v3.php'); 
	  
  	break; case "v4": 
	  include('web_v4.php'); 

	break; case "ben2002": 
	  include('web_ben2002.php'); 

	break; case "ben2004": 
	  include('web_ben2004.php'); 
    
	break; case "school": 
      include('web_school.php'); 
	 
}


?>