<?php
session_start();
session_unset();
session_destroy(); // Padam semua data session

header("Location: login.php"); // Hantar pengguna balik ke login
exit;
?>