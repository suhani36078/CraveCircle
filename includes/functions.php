<?php
if(session_status()===PHP_SESSION_NONE) session_start();
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function require_customer(){if(empty($_SESSION['user_id'])){header('Location: login.php');exit;}}
function require_admin(){if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}}
function balance(PDO $pdo,int $uid):int{$q=$pdo->prepare('SELECT COALESCE(SUM(points_change),0) FROM points_transactions WHERE user_id=?');$q->execute([$uid]);return (int)$q->fetchColumn();}
function flash($m,$t='success'){$_SESSION['flash']=['m'=>$m,'t'=>$t];}
function show_flash(){if(isset($_SESSION['flash'])){$f=$_SESSION['flash'];unset($_SESSION['flash']);echo '<p class="alert '.e($f['t']).'">'.e($f['m']).'</p>';}}
