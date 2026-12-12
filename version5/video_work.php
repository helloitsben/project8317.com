<?php

/*******************************************************************
/ Video Work Data Base
/
/ programmed by ben
/
/ update the location of the video documents here.
/
********************************************************************/

switch($_GET['id']) { 
	
	 case "001": 
	  include('video/commercials/ti1/ti1.php'); 
	break;
	
	 case "002": 
	  include('video/commercials/ti2/ti2.php'); 
    	break;
		
	 case "003": 
	  include('video/lifestyle/timeet330/timeet330.php'); 
	   	break;
		
	 case "004": 
	  include('video/lifestyle/timeet517/timeet517.php'); 
	   	break;
		
	 case "005": 
	  include('video/lifestyle/timeet712/timeet712.php'); 
	   	break;
		
	 case "006": 
	  include('video/lifestyle/timeet803/timeet803.php'); 
		break;
	
	 case "007": 
	  include('video/lifestyle/timeet9703/timeet9703.php'); 
 		break;
	
	 case "008": 
	  include('video/lifestyle/ti_lifestyle/ti_lifestyle.php');     
		break;
		
	 case "009": 
      include('video/movies/thought_process/thought_process.php'); 
	   	break;
		
	 case "010": 
      include('video/sports/socalbb/socalbb.php'); 
		break;
			 
	 case "011": 
      include('video/movies/iheartcarson/iheartcarson.php'); 
		break;
		
	  case "12":
	  include('video/musicvid/p1_fluorescence/p1_fluorescence.php'); 
		break;
		
	default: 
		include('blank.php');
	 
}

?>