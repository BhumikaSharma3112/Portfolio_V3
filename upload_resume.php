<?php
session_start();
include 'db_portfolio.php';
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['resume'])) {
  $id = $_SESSION['user_id'];
  $dir = __DIR__ . '/uploads/';
  if (!is_dir($dir)) { mkdir($dir, 0777, true); }
  $orig = basename($_FILES['resume']['name']);
  $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
  if ($ext !== 'pdf') { die('Only PDF allowed'); }
  $fname = 'resume_' . $id . '_' . time() . '.pdf';
  $target = $dir . $fname;
  if (move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
    $rel = 'uploads/' . $fname;
    $stmt = $conn_portfolio->prepare("UPDATE users SET resume=? WHERE id=?");
    $stmt->bind_param("si",$rel,$id);
    $stmt->execute();
    header('Location: dashboard.php'); exit;
  } else {
    echo 'Upload failed.';
  }
}
?>
