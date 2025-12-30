<?php
require_once __DIR__.'/../includes/db.php'; session_start(); if(!isset($_SESSION['admin'])) header('Location: login.php');
$comics = $conn->query('SELECT * FROM comics ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);
?><!doctype html><html><body><h3>Admin Dashboard</h3><a href='upload_comic.php'>Upload Comic</a><hr><?php foreach($comics as $c) echo '<div><strong>'.htmlspecialchars($c['title']).'</strong></div>'; ?></body></html>
