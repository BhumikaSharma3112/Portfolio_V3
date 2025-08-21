<?php
session_start();
include 'db_portfolio.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = $_SESSION['user_id'];
$stmt = $conn_portfolio->prepare("SELECT username,email,designation,education,about,skills,projects,template,resume FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$tpl = basename($user['template']);
$path = __DIR__ . "/templates/{$tpl}.php";
if (file_exists($path)) { include $path; } else { echo "Template not found."; }
?>
