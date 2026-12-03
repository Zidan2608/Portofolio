<?php
session_start();

/* ================================
   ROUTER: Redirect based on login status
=============================== */

// If not logged in, show landing page
if(!isset($_SESSION['role'])){
    header("location: landing.php");
    exit;
}

// If logged in as admin, redirect to admin dashboard
if($_SESSION['role'] == "admin"){
    header("location: admin/dashboard.php");
    exit;
}

// If logged in as user, redirect to cars page (user home)
header("location: cars.php");
exit;
?>