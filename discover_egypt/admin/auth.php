<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}
// if there isnot login ,it will go to login
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit; 
}
?>