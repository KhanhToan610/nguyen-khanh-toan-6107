<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Enochisa | Learning Space';
$isAdminArea = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false;
$root = $isAdminArea ? '../' : '';
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="<?= $root ?>assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= $root ?>index.php"><span class="brand-mark">E</span><span>ENOCHISA<small>LEARNING SPACE</small></span></a>
  <nav>
    <a href="<?= $root ?>index.php">Trang chủ</a><a href="<?= $root ?>about.php">Giới thiệu</a>
    <a href="<?= $root ?>subjects.php">Học tập</a><a href="<?= $root ?>projects.php">Dự án</a><a href="<?= $root ?>blog.php">Góc chia sẻ</a>
  </nav>
  <a class="admin-link" href="<?= $root ?>admin/">Quản trị ↗</a>
</header>
<main>
