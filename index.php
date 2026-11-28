<?php
session_start();
if(!empty($_SESSION['user_id'])) { header('Location: customer/dashboard.php'); exit; }
if(!empty($_SESSION['admin_id'])) { header('Location: admin/dashboard.php'); exit; }
header('Location: customer/login.php'); exit;
