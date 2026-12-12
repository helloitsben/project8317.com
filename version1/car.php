 <table border="0" width="560" cellspacing="0" bordercolor="#808080" cellpadding="0" background="files/tablebg.gif" bgcolor="#000000">
          <tr>
            <td width="100%" height="14">
              <p align="center"><font face="Verdana" size="1" color="#FFFFFF">Company Car ... uhhh yea =)</font></td>
          </tr>
          <tr>
            <td width="100%" bgcolor="#000000"><font size="1" face="Verdana" color="#ffffff">
<center>
| <a href="?id=misc&misc_id=car&car_id=specs" Title="View the Technical specs of The GS-R as listed in the Acura brochure">Technical Specs</a> | Performance | <a href="../gasmileage.html" target="_blank" title="View the table I use to keep track of my Gas Mileage"> My Fuel Economy</a> | Modifications | Picture archive | <a href="?id=misc&misc_id=car&car_id=video">Video</a> | <a href="http://www.itrsport.com" target="_blank" title="The Site that inspired me to document my car, Props to Josh">www.it<b><font color="#FF0000">R</font></b>sport.com</a> | </center>



<hr size="1">
<?php
if ($car_id == "specs") { 
  include('car2.html');
} 
elseif ($car_id == "performance") { 
  include('car3.html');
}

elseif ($car_id == "mods") { 
  include('car4.html');
}

elseif ($car_id == "pictures") { 
  include('car5.html');
}

elseif ($car_id == "video") { 
  include('car6.html');
}

else{
   include('car.html');
}
 ?> 
</font></td>
          </tr>
        </table>
