
<html>



<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Project 8317 :: Version 5</title>

<script language="JavaScript" type="text/JavaScript">
<!--
function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_validateForm() { //v4.0
  var i,p,q,nm,test,num,min,max,errors='',args=MM_validateForm.arguments;
  for (i=0; i<(args.length-2); i+=3) { test=args[i+2]; val=MM_findObj(args[i]);
    if (val) { nm=val.name; if ((val=val.value)!="") {
      if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
        if (p<1 || p==(val.length-1)) errors+='- '+nm+' must contain an e-mail address.\n';
      } else if (test!='R') { num = parseFloat(val);
        if (isNaN(val)) errors+='- '+nm+' must contain a number.\n';
        if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
          min=test.substring(8,p); max=test.substring(p+1);
          if (num<min || max<num) errors+='- '+nm+' must contain a number between '+min+' and '+max+'.\n';
    } } } else if (test.charAt(0) == 'R') errors += '- '+nm+' is required.\n'; }
  } if (errors) alert('The following error(s) occurred:\n'+errors);
  document.MM_returnValue = (errors == '');
}
//-->

<!-- Begin
function textCounter(field, countfield, maxlimit) {
   if(field.value.length > maxlimit){
      field.value = field.value.substring(0, maxlimit);
   }
   else{ 
      countfield.value = maxlimit - field.value.length;
   }
}
function cleartagboard() {
    document.tagboard.cjmsg.value="";
}  
function popUp(URL) {
    day = new Date();
    id = day.getTime();
    eval("page" + id + " = window.open(URL, '" + id + "','toolbar=0,scrollbars=no,location=0,statusbar=0,menubar=0,resizable=0,width=300,height=250,left = 262,top = 184');");
}
var isNav, isIE
if (parseInt(navigator.appVersion) >= 4) {
  if (navigator.appName == "Netscape")
    isNav = true
  else
    isIE = true
}
function showKeyValue(evt) {
  var keyValue
  if (isNav) 
    keyValue = evt.which
  else
    keyValue = window.event.keyCode
        
  if (keyValue == 13) {
    javascript:document.tagboard.submit();
  }
  return false
}
// End -->


</script>



<link href="design/version5.css" rel="stylesheet" type="text/css">
</head>
<body>
  <table width="790" height="100%" border="0" align="center" cellpadding="0" cellspacing="1" bgcolor="#000000"> 
<tr >
<td width="790" height="190" nowrap background="assets/header.jpg">&nbsp;</td>
</tr><tr bgcolor="#003366">
<td height="1" valign="middle"><div align="center">
        <table width="100%" height="15"  border="0" cellpadding="0" cellspacing="0">
          <tr align="center" valign="middle" class="table_head">
      <td width="15%" title="Home" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='main.php'">Home
</td>
      <td width="12%" title="Project8317.com Profile" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='profile.php'">Profile</td>
      <td width="13%" title="Graphic Design" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='graphics.php'">Graphics</td>
      <td width="13%" title="Photography" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='photography.php'">Photography</td>
      <td width="13%" title="Video Work" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='video.php'">Video Production</td>
      <td width="13%" title="Audio" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='audio.php'">Audio Production</td>
      <td width="12%" title="Web site design" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='web.php'">Web</td>
      <td width="12%" title="Contact me" style="cursor:hand" onMouseOver="this.style.background='#42688D'" onMouseOut="this.style.background='#003366'" onClick="window.location.href='contact.php'">Contact</td>
    </tr>
  </table>
</div>  </td>
</tr>

    <tr>
      <td height="100%" align="center" valign="top" background="assets/index_back.gif" bgcolor="#FFFFFF">
<br>        <table width="100%" height="100%"  border="0" cellpadding="1" cellspacing="5">
        <tr> 
          <td width="79%" rowspan="3" align="center" valign="top"> <p> 
              <?php include ("/home/ben/public_html/news/index.php"); ?>
              </p>
            <p>&nbsp;</p></td>
          <td width="21%" align="center" valign="top"> 
			
			<table width="128" border="0" cellpadding="1" cellspacing="0" bgcolor="#003366">
        <tr>
          <td><div align="center"><span class="table_head">Current Time</span></div></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellpadding="2" cellspacing="0" bgcolor="#FFFFFF">
                    <tr> 
                      <td bgcolor="#FFFFFF"> 
                        <!--
	  *****************************************
	  / Begin Clock instance
	  ******************************************
	  -->
                        <div align="center"> 
                          <applet code="Dgclock.class" CODEBASE="http://project8317.com/java-sys" width="100" height="30">
                            <param name="TimeFormat" value="%I">
                            <param name="ShowDate" value="no">
                            <param name="ShowFrame" value="no">
                            <param name="fg" value="black">
                            <param name="bg" value="white">
                          </applet>
                          <!-- End Clock instantiation -->
                        </div></td>
                    </tr>
                  </table></td>
        </tr>
      </table>
              
          </td>
        </tr>
        <tr> 
          <td align="center" valign="top"> 
            <?php
	  /*******************************************
	  / Advanced Poll
	  /
	  / Thanks to http://www.proxy2.de/scripts.php 
	  / For this nifty program
	  /
	  ********************************************/
	     include_once "/home/ben/public_html/polls/booth.php";
         echo $php_poll->poll_process("random");
     ?>
          </td>
        </tr>
        <tr>
          <td align="center" valign="top">
			
			<table width="128" border="0" cellpadding="1" cellspacing="0" bgcolor="#003366">
        <tr>
          <td><div align="center" class="style5">Say Hello</div></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellpadding="2" cellspacing="0" bgcolor="#FFFFFF">
              <tr>
                      <td bgcolor="#FFFFFF"> <form action="tagboard/tag.php" method="post" name="tagboard" target="tag" id="tagboard" onSubmit="MM_validateForm('name','','R','cjmsg','','R');return document.MM_returnValue">
                          <table width="100%" border="0">
                            <tr> 
                              <td height="15">
<div align="center">
                                  <span class="table_head"><iframe name="tag" border="0" frameborder="0" width="100%" height="150" align="center" src="tagboard/display.php" target="_blank"></iframe>
                                </span></div></td>
                            </tr>
                            <tr> 
                              <td class="table_body"><p><font size="1" face="Verdana, Arial, Helvetica, sans-serif">name:<br>
                                  <input name="name" type="text" class="transparent" size="20" maxlength="30">
                                  </font><br>
                                  </p></td>
                            </tr>
                            <tr>
                              <td class="table_body"><font size="1" face="Verdana, Arial, Helvetica, sans-serif">message:<br>
                                  <textarea name="cjmsg" cols="23" rows="2" wrap="VIRTUAL" class="transparent" type="text"></textarea>
                              </font></td>
                            </tr>
                            <tr>
                              <td><input type="submit" class="transparent" value="Tag"> 
                                <input type="button" class="transparent" OnClick="popUp('tagboard/insert.php')" value="Xtras"></td>
                            </tr>
                          </table>
                          </form>
                        <p>&nbsp;</p>
                    </td>
              </tr>
          </table></td>
        </tr>
      </table>
			
			
		  </td>
        </tr>
        </table>
      <span class="table_head"></span> </span><div align="center"></div></td>
    </tr>
    <tr bgcolor="#003366">
      <td width="790" height="1" valign="top">
        <p align="left">
 
</p>      </td>
    </tr>
  <center>

  </center>
</table>
</body>

</html>