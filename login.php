<?php
require __DIR__ . '/includes/helpers.php';
if (!empty($_SESSION['user'])) { header('Location: welcome.php'); exit; }

$errors = []; $email = ''; $notice = '';
if (isset($_GET['registered'])) $notice = 'account created. log in below.';
if (isset($_GET['out'])) $notice = 'you have been logged out.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    if (!csrf_ok()) $errors['form'] = 'session expired. try again.';
    if ($email === '') $errors['email'] = 'email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'enter a valid email';
    if ($password === '') $errors['password'] = 'password is required';

    if (!$errors) {
        $user = find_user($email);
        if (!$user || !password_verify($password, $user['hash'])) {
            $errors['password'] = 'email or password is incorrect';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = ['name' => $user['name'], 'email' => $user['email']];
            if (!empty($_POST['remember'])) setcookie(session_name(), session_id(), time() + 60*60*24*30, '/');
            header('Location: welcome.php'); exit;
        }
    }
}
$title = 'log in';
require __DIR__ . '/includes/header.php';
?>
<main class="stage">
  <div class="photo" tabindex="0">
    <img class="base" src="<?= e(asset_url('photo')) ?>" alt="Man in a cap sitting on rocks by the sea">
    <img class="alt" src="<?= e(asset_url('photo-hover')) ?>" alt="" aria-hidden="true">
  </div>
  <section class="panel">
    <h1>log in</h1>
    <img class="bars" src="<?= e(asset_url('barcode')) ?>" alt="">
    <p class="sub">come and listen</p>

    <form method="post" novalidate data-form="login">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <?php if ($notice): ?><p class="banner" role="status"><?= e($notice) ?></p><?php endif; ?>
      <?= field_error($errors, 'form') ?>

      <div class="field<?= isset($errors['email']) ? ' bad' : '' ?>">
        <label for="email">email</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" value="<?= e($email) ?>" autocomplete="email">
        <?= field_error($errors, 'email') ?>
      </div>

      <div class="field<?= isset($errors['password']) ? ' bad' : '' ?>">
        <label for="password">password</label>
        <div class="pw">
          <input id="password" name="password" type="password" placeholder="your password" autocomplete="current-password">
          <button type="button" class="show" data-toggle="password">show</button>
        </div>
        <?= field_error($errors, 'password') ?>
      </div>

      <div class="row">
        <label class="check"><input type="checkbox" name="remember" <?= !empty($_POST['remember']) ? 'checked' : '' ?>> remember me</label>
        <a class="link" href="#">forgot password?</a>
      </div>

      <button class="btn" type="submit">log in</button>
      <p class="swap">no account yet? <a href="register.php">sign up</a></p>
    </form>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
