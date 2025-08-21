<?php
// Database connection (v3)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'portfolio_portal_v3';

$conn_portfolio = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn_portfolio->connect_error) {
    die('Connection failed: ' . $conn_portfolio->connect_error);
}
?>
