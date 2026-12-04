<?php
require __DIR__ . '/includes/helpers.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
$title = 'welcome';
$nav_extra = '<a href="logout.php">log out</a>';
require __DIR__ . '/includes/header.php';
?>
<main class="welcome">
  <img class="shot" src="<?= e(asset_url('welcome')) ?>" alt="Mac sitting on rocks by the sea">
  <h1>enjoy this picture of mac &lt;3</h1>
  <img class="bars" src="<?= e(asset_url('barcode')) ?>" alt="">
  <p class="sub">I love macdemarccc</p>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
