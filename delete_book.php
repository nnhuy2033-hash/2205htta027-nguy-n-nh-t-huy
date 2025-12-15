<?php
session_start(); require 'db.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");
$id = $_GET['id'];
$pdo->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
header("Location: books.php?deleted=1");
?>