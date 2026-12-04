<?php
require __DIR__ . '/includes/helpers.php';
if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
$title = 'welcome';
require __DIR__ . '/includes/header.php';
?>
<main class="stage">
  <div class="photo" tabindex="0">
    <img class="base" src="<?= e(asset_url('photo')) ?>" alt="Man in a cap sitting on rocks by the sea">
    <img class="alt" src="<?= e(asset_url('photo-hover')) ?>" alt="" aria-hidden="true">
  </div>
  <section class="panel">
    <h1>welcome</h1>
    <img class="bars" src="<?= e(asset_url('barcode')) ?>" alt="">
    <p class="sub">glad you're here</p>
    <p class="banner" role="status">logged in as <?= e($_SESSION['user']['name']) ?> (<?= e($_SESSION['user']['email']) ?>)</p>
    <a class="btn btn-link" href="logout.php">log out</a>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
