
<html>

<head>
<title>Project 8317: rejected designs</title>

<style fprolloverstyle>A:hover {color: #0F1825; text-decoration: none}
	
body,textarea { 
        scrollbar-face-color: #000000; 
	  scrollbar-shadow-color: #ffffff; 
   	   scrollbar-highlight-color: #ffffff; 
	    scrollbar-3dlight-color: #808080; 
	   scrollbar-darkshadow-color:#000000; 
	  scrollbar-track-color: #808080;
	   scrollbar-arrow-color: #ffffff;
		}	
</style>

</head>

<body bgcolor="#808080" text="#000000" link="#ff0000" vlink="#ff0000" alink="#000000" topmargin="0">

<div align="center">
  <center>
  <table border="0" width="745" height="100%" cellspacing="0" cellpadding="5" bgcolor="#C0C0C0" bordercolor="#000000">
    <tr>
      <td width="100%" valign="top" align="left">
        <table border="0" width="100%" cellspacing="0" cellpadding="5">
          <tr>
            <td width="100%" colspan="2">
              <p style="border: 1 solid #000000"><img border="0" src="files/reject.jpg" width="750" height="253"></td>
          </tr>
          <tr>
            <td width="25%" valign="top" align="center">
            <table border="0" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%">
                    <p style="border: 1 solid #000000" align="center"><font face="Arial" size="2">Who?</font></td>
                </tr>
                <tr>
                  <td width="100%">
                    <p align="center"><img border="0" src="files/biopic.jpg" width="140" height="103"></p>
                  </td>
                </tr>
                <tr>
                  <td width="100%">
                    <hr noshade size="1" color="#000000">
                  </td>
                </tr>
                <tr>
                  <td width="100%"><b><font size="1" face="Verdana">Name:</font></b><font size="1" face="Verdana">
                    Ben D.<br>
                    <b>Birthday : </b><b><br>
                    Age: </b>19<br>
                    <b>Currently:</b> Single / Not looking<br>
                    <b>Occupation: </b>CSULB Student<br>
                    <b>Location :</b> Manhattan Beach, CA<br>
                    <b>Hobbies:</b> Bodyboarding</font></td>
                </tr>
              </table>
            &nbsp;
              <table border="0" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%">
                    <p style="border: 1 solid #000000" align="center"><font face="Arial" size="2">Archived
                    Reading</font></td>
                </tr>
                <tr>
                  <td width="100%"><?php include('archive.html');?></td>
                </tr>
              </table>
                          &nbsp;
              <table border="0" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%">
                    <p style="border: 1 solid #000000" align="center"><font face="Arial" size="2">Guest
                    book</font></td>
                </tr>
                <tr>
                  <td width="100%">
                    <p align="center"><font face="Arial" size="1"><a href="guestbook.php?action=new" target="_blank">Sign</a>
                    | <a href="guestbook.php?action=view" target="_blank">View</a></font></p>
                  </td>
                </tr>
              </table>
            </td>
            <td width="75%" valign="top" align="center"><?php
               if (
                     isset($p)) {include("$p");} 
                     else {include("journal.html");
                    }
               ?>
</td>
          </tr>
        </table>
            </td>

          </tr>
        </table>
  </center>
</div>

</body>

</html>
