<?php
session_start();
session_destroy();
if (isset($_COOKIE)) {
	foreach ($_COOKIE as $key => $value) {
	  setcookie($key, "", time() - 3600, "/");
	}
  }
header('Location: login.html');
exit;
?>