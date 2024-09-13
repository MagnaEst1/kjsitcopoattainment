<?php
session_start();
session_unset();
session_destroy();

if (isset($_COOKIE)) {
	foreach ($_COOKIE as $key => $value) {
	  setcookie($key, "", time() - 360000, "/");
	}
  }
  echo '<html><head>';
  echo '<script>window.onload = function() { sessionStorage.clear(); }</script>';
  echo '<meta http-equiv="refresh" content="1;url=adminlogin.html">';
  echo '</head><body></body></html>';
exit;
?>
