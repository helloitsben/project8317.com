 <table border="0" width="560" cellspacing="0" bordercolor="#808080" cellpadding="0" background="files/tablebg.gif" bgcolor="#000000">
          <tr>
            <td width="100%" height="14">
              <p align="center"><font face="Verdana" size="1" color="#FFFFFF">Journal</font></td>
          </tr>
          <tr>
            <td width="100%" bgcolor="#000000"><font size="1" face="Verdana" color="#ffffff">
<?php

   if (isset($article)) {
     include("$article");
   } else {
   include("journal.html");}

?> 
</font></td>
          </tr>
        </table>

