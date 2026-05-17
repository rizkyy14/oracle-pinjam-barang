<?php
session_start();
session_unset();
session_destroy();

// Redirect ke halaman login atau home
header("Location: index.php"); 
exit();
?>