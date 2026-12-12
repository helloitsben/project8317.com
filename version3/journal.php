
<html>

<head>
<title>Rejected Media : Writing</title>


     <style fprolloverstyle>
body,textarea {
scrollbar-face-color: #808080; 
       scrollbar-shadow-color: #ffffff;   
   	   scrollbar-highlight-color: #ffffff; 
	    scrollbar-3dlight-color: #808080; 
	   scrollbar-darkshadow-color:#808080; 
	  scrollbar-track-color: #808080;
       scrollbar-arrow-color: #ffffff;}
       
       </style>  </head>
   
    <body bgcolor="#808080" text="#FFFFFF" link="#FFFFFF" vlink="#FFFFFF" alink="#FFFFFF" topmargin="0" leftmargin="0" bgproperties="fixed">


   

        <table border="0" width="100%" cellspacing="0" cellpadding="5">
          <tr>
            <td width="25%" valign="top" align="center">
              <table border="0" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td width="100%">
                    <p style="border: 1 solid #365869" align="center"><font face="Arial" size="2">Archived
                    Reading</font></td>
                </tr>
                <tr>
                  <td width="30%"><?php include('archive.html');?></td>
                </tr>
              </table>
            </td>
            <td width="70%" valign="top" align="center"><?php
               if (
                     isset($p)) {include("$p");} 
                     else {include("journal.html");
                    }
               ?>
</td>
          </tr>
        </table>

</body>

</html>
