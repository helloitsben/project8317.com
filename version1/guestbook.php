<html>

<head>
<title>..:: Project : 8317 :: Guest Entries ::.. </title>
<style fprolloverstyle>A:hover {color: #0F1825; text-decoration: none}

body,textarea { 
        scrollbar-face-color: #000000; 
	  scrollbar-shadow-color: #ffffff; 
   	   scrollbar-highlight-color: #ffffff; 
	    scrollbar-3dlight-color: #535B5F; 
	   scrollbar-darkshadow-color:#000000; 
	  scrollbar-track-color: #0F1825;
	   scrollbar-arrow-color: #ffffff;
		}
		
</style>
</head>

<body bgcolor="#0F1825" text="#FFFFFF" link="#FFFFFF" vlink="#FFFFFF" alink="#0F1825" topmargin="0" leftmargin="0">

<div align="center">

<center>
 <table border="0" width="560" cellspacing="0" bordercolor="#808080" cellpadding="0" background="files/tablebg.gif" bgcolor="#000000">
          <tr>
            <td width="100%" height="14">
              <p align="center"><font face="Verdana" size="1" color="#FFFFFF">Guest Entries</font></td>
          </tr>
          <tr>
            <td width="100%" bgcolor="#000000"><font size="1" face="Verdana" color="#ffffff">
<?php 

// File that contains the data
$filelocation="gbookentries.txt";  
//Name of this document here
$boardname="guestbook.php"; 

// Password for the admin section
$pass="editmynutz";

// The message to display when someone entered data $name is the name then
$thanksmessage="<br><br><b>Thank you $name for your entry!</b><br>";

// The message to display, if there is an error 
$errormessage="<br><br><b>Oops! You seem to have forgotten either your name or the message!</b><br>";

// Defines, if special characters should be converted to their html equivalents like > to &gt;
// 1 enables and 0 disables this feature
$specialchars=1;

// Defines, if Ascii linebreaks (people pressing enter while filling the form should become
// html linebreaks <br>
// 1 enables and 0 disables this feature
$linebreaks=1;

// Entrytext, displayed every time the guestbooks gets loaded
$entrytext = "Guestbook";

// Maximal length of the words, to prevent someone killing your layout 
$maxwordlength = 30;

// Rules, displayed when you enter some text...
$rules = "No Spam Allowed";

if (!$pw || $pw != $pass){
/*-----------------------------------------------------------------------------------------------
					Adding a new entry to the data file
------------------------------------------------------------------------------------------------*/
	if ($edit == "yes"){
	// test if someone forgot to enter spaces.
	$spaces = explode(" ",$message);
	for ($i=0;$i<sizeof($spaces);$i++){
	if (strlen($spaces[$i]) > $maxwordlength) $bozo="yes";
	}
	$spaces = explode(" ",$name);
	for ($i=0;$i<sizeof($spaces);$i++){
	if (strlen($spaces[$i]) > $maxwordlength) $bozo="yes";
	}
	// When there is missing data, display the errormessage and reprint the form
	if ($name == "" || $message =="" || $bozo == "yes"){
		echo $errormessage."\n";
		if ($bozo = "yes") echo "Sorry, please use spaces in your entries!";
			echo "
			<form>
			<dl>
			<dt>Handle:</dt>
			<dd><input type=\"text\" name=\"name\" value=\"$name\" size=30></dd>
			<dt>eMail:</dt>
			<dd><input type=\"text\" name=\"email\" value=\"$email\" size=30></dd>
			<dt>url:</dt>
			<dd><input type=\"text\" name=\"url\" value=\"$url\" size=30></dd>
			<dt>Message:</dt>
			<dd><textarea name=\"message\" cols=30 rows=5>".$message."</textarea></dd>
			</dl>
			<div align=\"center\">
			<input type=\"hidden\" name=\"edit\" value=\"yes\">
			<input type=\"submit\" value=\"Sign in!\" border=0>
			</div>
			</form>
			";
		}
		// If all the entries are correct, display thanksmessage add to datafile
		else {
			echo $thanksmessage."\n";
			// Change % and # to percent and no, to avoid wrong splitting of the data.
			$message = eregi_replace("#","no.",$message);
			$message = eregi_replace("%","percent",$message);
			$name = eregi_replace("#","no.",$name);
			$name = eregi_replace("%","percent",$name);
			// When specialchars are to be replaced...
			if ($specialchars==1){
				$message=htmlentities($message);
				$name=htmlentities($name);
				}			
			// When ASCII Linebreaks should become <br>s
			if ($linebreaks==1){$message = nl2br($message);}
			// When there is no datafile yet, create a new one
			if (!file_exists($filelocation)) {
				$newfile = fopen($filelocation,"w+");
				fclose($newfile);
				}
			// Add the data to the end of the datafile
					$newfile = fopen($filelocation,"r");
			$content = fread($newfile, filesize($filelocation));
			fclose($newfile);
			$lines = explode("%",$content);
			$counter = sizeof($lines);
			$newfile = fopen($filelocation,"a+");
			$add = "%".$counter."#".$name."#".$email."#".$url."#".date("F jS Y")."#".$message."\n";
			fwrite($newfile, $add);
			fclose($newfile);
		}
	}
	
/*-----------------------------------------------------------------------------------------------
					Introduction Screen when there is no data from the form
------------------------------------------------------------------------------------------------*/
	if ($action != "view" && $action !="new"){
		if ($edit=="yes"){
			echo "<p align=\"right\"><a href=\"$boardname?action=view\">View Guestbook</a><br></p>";
		}
		else {
			echo $entrytext;
			echo "<br><br><p align=\"right\"><a href=\"guestbook.php?action=view\">View Guestbook</a><br>		<a href=\"guestbook.php?action=new\">Sign Guestbook</a><br></p>";
		}
	}
	//                  If the guestbook is displayed, show the sign Guestbook Link
	if ($action == "view"){echo "<p align=\"right\"><a href=\"guestbook.php?action=new\">Sign Guestbook</a><br></p>";}
	
	//                 If someone enters data, allow him to go back to the Guestbook
	if ($action == "new"){echo "<p align=\"right\"><a href=\"guestbook.php?action=view\">View Guestbook</a><br></p>";}
	
/*-----------------------------------------------------------------------------------------------
                 					   Display the guestbook 
------------------------------------------------------------------------------------------------*/
	
	if ($action=="view"){
		echo $entrytext;
		// When there is no data file, create a new one and say there are no entries.
		if (!file_exists($filelocation)) {
		$newfile = fopen($filelocation,"w+");
		fclose($newfile);
		echo "There are no entries yet";
		}
		// Open the datafile and read the content
		$newfile = fopen($filelocation,"r");
		$content = fread($newfile, filesize($filelocation));
		fclose($newfile);
		// Remove the slashes PHP automatically puts before special characters
		$content=stripslashes($content);
		// Put the entries into the array lines
		$lines = explode("%",$content);
		// Define and fill the reverse array (showing the last entry first)
		$rev=array();
              $f=0;
              for ($i=sizeof($lines)-1;$i>=1;$i--){
              $rev[$f]=$lines[$i];
              $f++;
              }
		$lines=$rev;
		// Display all the entries of the guestbook
		while(list($key)= each ($lines)){
			/*
			/ split the data lines into a user array
			/ user[0] is the name, [1] is the email, [2] is the url [3] is the date and [4] the message
			*/
			$urladd="";
			$mailadd="";
			$user = explode("#",$lines[$key]);
			// if there is an email, display an email link
			if ($user[2] != ""){$mailadd="<a href=\"mailto:".$user[2]."\">email</a>";}
			// if there is a url, display a link
			if ($user[3] != ""){
				// if people were dumb enough not to add http:// do so 
				if (substr($user[3],0,7)!= "http://"){
					$user[3]="http://".$user[3];
				}
				$urladd="<a href=\"".$user[3]."\" target=\"_blank\">url</a>";
			}
			// Display the entries, here you can tweak HTML
			echo "<font face=Verdana size=1>
			<dl><dt><table border=0 width=430 cellspacing=0 cellpadding=1 bordercolor=#000000>
            <tr>
              <td width=100%><font face=Verdana size=1>
<b>$user[1]</b>&nbsp;&nbsp;$mailadd&nbsp;$urladd&nbsp;&nbsp;($user[4])</font>
			</dt><br><b><font face=Verdana size=1>comments:</b><br><dd>$user[5]
</font></td>
            </tr>
          </table><br><hr size=1><br></dd>\n</dl></font>
<br>";
			}
	}
	
/*-----------------------------------------------------------------------------------------------
                 Add a new entry to the guestbook, display the rules and show the form.
------------------------------------------------------------------------------------------------*/
	if ($action == "new"){
		echo "$rules<br>\n
		<form>
		<dl>
		<dt>Name:</dt>
		<dd><input type=\"text\" name=\"name\" size=20
style=\"	width : 144px;
	height : 18px;
	border-width : 1px;
	background-color : transparent;);
	font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: ffffff; font-weight: normal \"></dd>
		<dt>eMail:</dt>
		<dd><input type=\"text\" name=\"email\" size=20
style=\"	width : 144px;
	height : 18px;
	border-width : 1px;
	background-color : transparent;);
	font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: ffffff; font-weight: normal \"

></dd>
		<dt>url:</dt>
		<dd><input type=\"text\" name=\"url\" size=20

style=\"	width : 144px;
	height : 18px;
	border-width : 1px;
	background-color : transparent;);
	font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: ffffff; font-weight: normal \"

></dd>
		<dt>Message:</dt>
		<dd><textarea name=\"message\" cols=30 rows=5

style=\"
	border-width : 1px;
	background-color : transparent;);
	font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: ffffff; font-weight: normal \"

></textarea></dd>
		</dl>
		<div align=\"center\">
		<input type=\"hidden\" name=\"edit\" value=\"yes\"

style=\"	border-width : 1px;
	background-color : transparent;);
	font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: ffffff; font-weight: normal \"


>
		<input type=\"submit\" value=\"Add Entry\" border=0
style=\"
	border-width : 1px;
	background-color : transparent;);
	font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: ffffff; font-weight: normal \"


>
		</div>
		</form>
		";
	}
	
	
	// If the guestbook is displayed, show the sign Guestbook Link
	if ($action == "view"){echo "<p align=\"right\"><a href=\"$boardname?action=new\">Sign Guestbook</a><br></p>";}
	
	// If someone enters data, allow him to go back to the Guestbook
	if ($action == "new"){echo "<p align=\"right\"><a href=\"$boardname?action=view\">View Guestbook</a><br></p>";}
	echo "\n\n<!-- Trying too find the script? -->\n\n";
	}

/*-----------------------------------------------------------------------------------------------	
									Admin Section!
------------------------------------------------------------------------------------------------*/
if ($pw == $pass){

// Display entries with delete / edit buttons
	if (!$del && !$edit & !$add){
		echo $entrytext;
		// When there is no data file, create a new one and say there are no entries.
		if (!file_exists($filelocation)) {
		$newfile = fopen($filelocation,"w+");
		fclose($newfile);
		echo "There are no entries yet";
		}
		// Open the datafile and read the content
		$newfile = fopen($filelocation,"r");
		$content = fread($newfile, filesize($filelocation));
		fclose($newfile);
		// Remove the slashes PHP automatically puts before special characters
		$content=stripslashes($content);
		// Put the entries into the array lines
		$lines = explode("%",$content);
		// Define and fill the reverse array (showing the last entry first)
		$rev=array();
              $f=0;
              for ($i=sizeof($lines)-1;$i>=1;$i--){
              $rev[$f]=$lines[$i];
              $f++;
              }
		$lines=$rev;
		// Display all the entries of the guestbook
		while(list($key)= each ($lines)){
			/*
			/ split the data lines into a user array
			/ user[0] is the name, [1] is the email, [2] is the url [3] is the date and [4] the message
			*/
			$urladd="";
			$mailadd="";
			$user = explode("#",$lines[$key]);
			// if there is an email, display an email link
			if ($user[2] != ""){$mailadd="<a href=\"mailto:".$user[1]."\">email</a>";}
			// if there is a url, display a link
			if ($user[3] != ""){
				// if people were dumb enough not to add http:// do so 
				if (substr($user[3],0,7)!= "http://"){
					$user[3]="http://".$user[3];
				}
				$urladd="<a href=\"".$user[3]."\" target=\"_blank\">url</a>";
			}
			// Display the entries, here you can tweak HTML
			echo "
			<dl><dt><b>$user[1]</b>&nbsp;&nbsp;$mailadd&nbsp;$urladd&nbsp;&nbsp;($user[4])
			</dt><dd>$user[5]</dd>\n</dl>";
			echo '<table border=0><tr><td><form><input type="hidden" name="pw" value="'.$pw.'"><input type="hidden" name="del" value="'.$user[0].'"><input type="submit" value="delete"></form></td><td><form><input type="hidden" name="pw" value="'.$pw.'"><input type="hidden" name="edit" value="'.$user[0].'"><input type="submit" value="edit"></form></td></tr></table>';
			}
	}

// edit entry 

if ($edit){
	// is there already a file? (sheer paranoia)
	if (!file_exists($filelocation)) {
	$newfile = fopen($filelocation,"w+");
	fclose($newfile);
	echo "There are no entries yet";
	}
	// Read data into content
	$newfile = fopen($filelocation,"r");
	$content = fread($newfile, filesize($filelocation));
	fclose($newfile);
	// remove slashes
	$content=stripslashes($content);
	// divide into entries
	$lines = explode("%",$content);
	// loop over entries
	while(list($key)= each ($lines)){
		// when the entry is the one to be edited, split in and display the form with the data
		if ($key == $edit){$user = explode("#",$lines[$key]);}
		}
		echo "
			<form>
			<dl>
			<dt>Handle:</dt>
			<dd><input type=\"text\" name=\"name\" value=\"".$user[1]."\" size=30></dd>
			<dt>eMail:</dt>
			<dd><input type=\"text\" name=\"email\" value=\"".$user[2]."\" size=30></dd>
			<dt>url:</dt>
			<dd><input type=\"text\" name=\"url\" value=\"".$user[3]."\" size=30></dd>
			<dt>date:</dt>
			<dd><input type=\"text\" name=\"date\" value=\"".$user[4]."\" size=30></dd>
			<dt>Message:</dt>
			<dd><textarea name=\"message\" cols=30 rows=5>".$user[5]."</textarea></dd>
			</dl>
			<div align=\"center\">
			<input type=\"hidden\" name=\"add\" value=\"".$user[0]."\"><input type=\"hidden\" name=\"pw\" value=\"$pw\">
			<input type=\"submit\" value=\"save changes\" border=0>
			</div>
			</form>
		";
}

// Add the changed data to the datafile

if ($add){
	if (!file_exists($filelocation)) {
		$newfile = fopen($filelocation,"w+");
		fclose($newfile);
		}
	// exchange invalid characters
	$message = eregi_replace("#","no.",$message);
	$message = eregi_replace("%","percent",$message);
	$name = eregi_replace("#","no.",$name);
	$name = eregi_replace("%","percent",$name);
	// When specialchars are to be replaced...
	if ($specialchars==1){$message=htmlentities($message);}
	// When ASCII Linebreaks should become <br>s
	if ($linebreaks==1){$message = nl2br($message);}
	// clear the filedata
	$newdatas="";
	// read in old file...
	$newfile = fopen($filelocation,"r");
	$content = fread($newfile, filesize($filelocation));
	fclose($newfile);
	// strip the slashes PHP adds
	$content=stripslashes($content);
	// divide into entries
	$lines = explode("%",$content);
	// loop over entries
	while(list($key)= each ($lines)){
		// when the entry is not the one to be changed...
		if ($key != $add){
			// when it's not the first entry, don't add a % (prevents blank entry)
			if ($key != 0){$newdatas .= "%";}
			// else simply put in the old data
			$newdatas .= $lines[$key];
			}
		// if the entry is the one that was changed, insert the new data
		else {$newdatas .= "%".$add."#".$name."#".$email."#".$url."#".$date."#".$message;}
		}
		// overwrite the old data file...
		$newfile = fopen($filelocation,"w+");
		fwrite($newfile, $newdatas);
		fclose($newfile);
		// display linkbutton back
		echo "<div align=\"center\">The data of entry ".$name." has been changed!<form><input type=\"hidden\" name=\"pw\" value=\"$pw\"><input type=hidden name=action value=view><input type=submit value=\"see changes\"></form></div>";
}	
		
// Delete entry 
	if ($del){
		// check for datafile
		if (!file_exists($filelocation)) {
			$newfile = fopen($filelocation,"w+");
			fclose($newfile);
			}
		// reset datavariable
		$newdatas="";
		// read in old data
		$newfile = fopen($filelocation,"r");
		$content = fread($newfile, filesize($filelocation));
		fclose($newfile);
		// remove slashes
		$content=stripslashes($content);
		// divide into entries
		$lines = explode("%",$content);
		// reset new entry counter
		$count=0;
		// loop over entries
		while(list($key)= each ($lines)){
			// when the entry is not the one to be deleted...
			if ($key != $del){
			// when it's not the first entry, don't add a % (prevents blank entry)
			if ($key != 0){$newdatas .= "%";}
			// divide into data chunks
			$user = explode("#",$lines[$key]);
			// add new counter and add the data
			if ($key != 0){$newdatas .= $count."#".$user[1]."#".$user[2]."#".$user[3]."#".$user[4]."#".$user[5];}
			// increase counter
			$count++;
			}
			}
			// replace old data file
			$newfile = fopen($filelocation,"w+");
			fwrite($newfile, $newdatas);
			fclose($newfile);
			echo "<div align=\"center\">The entry has been deleted<form><input type=hidden name=action value=view><input type=\"hidden\" name=\"pw\" value=\"$pw\"><input type=submit value=\"see changes\"></form></div>";
		}
}
?>


</font></td>
          </tr>
        </table>

 </center>
</div>

</body>
</html>