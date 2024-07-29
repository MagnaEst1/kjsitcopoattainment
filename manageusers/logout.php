<?php
session_unset();
session_destroy();

if (isset($_COOKIE)) {
	foreach ($_COOKIE as $key => $value) {
	  setcookie($key, "", time() - 3600, "/");
	}
  }
  
header('Location: login.html');
exit;
?>
<html>
	<script>
		window.onload = function() {
		sessionStorage.clear();}