<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | mac demarco</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="login.php">mac demarco</a>
  <nav aria-label="main"><a href="#">music</a><a href="#">tour</a><a href="#">shop</a><?= $nav_extra ?? "" ?></nav>
</header>
