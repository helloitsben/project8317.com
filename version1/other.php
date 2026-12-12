<?php
if ($misc_id == "car") { 
  include('car.php');
} 
elseif ($misc_id == "mp3") { 
  include('mp3archive.php');
}

elseif ($misc_id == "friends") { 
  include('friends.php');
}

else{
   include('other.html');
}
 ?> 