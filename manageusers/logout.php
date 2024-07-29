<?php
session_unset();
session_destroy();
session_start();
if (isset($_COOKIE)) {
	foreach ($_COOKIE as $key => $value) {
	  setcookie($key, "", time() - 3600, "/");
	}
  }
  
header('Location: login.html');
exit;
?>