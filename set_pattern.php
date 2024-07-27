<?php
if (isset($_POST['pattern'])) {
    $pattern = $_POST['pattern'];
    setcookie('pattern', $pattern, time() + 31536000); // expires in 1 year
}
?>