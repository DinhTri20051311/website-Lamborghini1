<?php
session_start();
session_unset();
session_destroy();
header("Location: /LAMBORGHINI1/index.php");
exit;
?>