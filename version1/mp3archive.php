 <table border="0" width="560" cellspacing="0" bordercolor="#808080" cellpadding="0" background="files/tablebg.gif" bgcolor="#000000">
          <tr>
            <td width="100%" height="14">
              <p align="center"><font face="Verdana" size="1" color="#FFFFFF">MP3 archive</font></td>
          </tr>
          <tr>
            <td width="100%" bgcolor="#000000"><font size="1" face="Verdana" color="#ffffff">
<p>

<?php
if ($mp3_id == "cd1") { 
  include('mp3cd01.html');
} 
elseif ($mp3_id == "cd2") { 
  include('mp3cd02.html');
}
elseif ($mp3_id == "cd3") { 
  include('mp3cd03.html');
}
elseif ($mp3_id == "cd4") { 
  include('mp3cd04.html');
}
elseif ($mp3_id == "cd5") { 
  include('mp3cd05.html');
}
elseif ($mp3_id == "cd6") { 
  include('mp3cd06.html');
}
elseif ($mp3_id == "cd7") { 
  include('mp3cd07.html');
}
elseif ($mp3_id == "cd8") { 
  include('mp3cd08.html');
}
elseif ($mp3_id == "cd9") { 
  include('mp3cd09.html');
}
elseif ($mp3_id == "cd10") { 
  include('mp3cd10.html');
}
elseif ($mp3_id == "cd11") { 
  include('mp3cd11.html');
}
elseif ($mp3_id == "cd12") { 
  include('mp3cd12.html');
}
elseif ($mp3_id == "cd13") { 
  include('mp3cd13.html');
}
elseif ($mp3_id == "cd14") { 
  include('mp3cd14.html');
}
elseif ($mp3_id == "cd15") { 
  include('mp3cd15.html');
}
elseif ($mp3_id == "cd16") { 
  include('mp3cd16.html');
}
elseif ($mp3_id == "master") { 
  include('mp3master.php');
}
else{
   include('mp3intro.txt');
}
 ?> 

</font></p>
      <p><hr size=1></p>
      <p><font size="1" face="Verdana">Browse CD # : <br>
        <a href="?id=misc&misc_id=mp3&mp3_id=cd1">01</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd2">02</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd3">03</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd4">04</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd5">05</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd6">06</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd7">07</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd8">08</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd9">09</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd10">10</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd11">11</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd12">12</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd13">13</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd14">14</a>
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd15">15</a> 
      | <a href="?id=misc&misc_id=mp3&mp3_id=cd16">16</a>
      </font></p>
      <p><font size="1" face="Verdana"><a href="?id=misc&misc_id=mp3&mp3_id=master">Master
      list</a> (clicking this will take a while to load)</font></p>


</font></td>
          </tr>
        </table>

    