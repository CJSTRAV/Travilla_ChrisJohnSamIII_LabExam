<?php
require __DIR__ . '/includes/helpers.php';
if (!empty($_SESSION['user'])) { header('Location: welcome.php'); exit; }

$errors = []; $name = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    if (!csrf_ok()) $errors['form'] = 'session expired. try again.';
    if ($name === '') $errors['name'] = 'name is required';
    elseif (mb_strlen($name) > 60) $errors['name'] = 'keep your name under 60 characters';

    if ($email === '') $errors['email'] = 'email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'enter a valid email';
    elseif (find_user($email)) $errors['email'] = 'that email is already registered';

    if ($password === '') $errors['password'] = 'password is required';
    elseif (strlen($password) < 8) $errors['password'] = 'at least 8 characters';
    elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) $errors['password'] = 'include a letter and a number';

    if ($confirm === '') $errors['confirm'] = 'confirm your password';
    elseif ($password !== $confirm) $errors['confirm'] = "passwords don't match";

    if (!$errors) {
        $users = load_users();
        $users[] = ['name' => $name, 'email' => $email, 'hash' => password_hash($password, PASSWORD_DEFAULT), 'created' => date('c')];
        save_users($users);
        header('Location: login.php?registered=1'); exit;
    }
}
$title = 'sign up';
require __DIR__ . '/includes/header.php';
?>
<main class="stage">
  <div class="photo" tabindex="0">
    <img class="base" src="<?= e(asset_url('photo')) ?>" alt="Man in a cap sitting on rocks by the sea">
    <img class="alt" src="<?= e(asset_url('photo-hover')) ?>" alt="" aria-hidden="true">
  </div>
  <section class="panel">
    <h1>sign up</h1>
    <img class="bars" src="<?= e(asset_url('barcode')) ?>" alt="">
    <p class="sub">come and join</p>

    <form method="post" novalidate data-form="register">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <?= field_error($errors, 'form') ?>

      <div class="field<?= isset($errors['name']) ? ' bad' : '' ?>">
        <label for="name">name</label>
        <input id="name" name="name" type="text" placeholder="juan dela cruz" value="<?= e($name) ?>" autocomplete="name">
        <?= field_error($errors, 'name') ?>
      </div>

      <div class="field<?= isset($errors['email']) ? ' bad' : '' ?>">
        <label for="email">email</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" value="<?= e($email) ?>" autocomplete="email">
        <?= field_error($errors, 'email') ?>
      </div>

      <div class="field<?= isset($errors['password']) ? ' bad' : '' ?>">
        <label for="password">password</label>
        <div class="pw">
          <input id="password" name="password" type="password" placeholder="make a password" autocomplete="new-password">
          <button type="button" class="show" data-toggle="password">show</button>
        </div>
        <?= isset($errors['password']) ? field_error($errors, 'password') : '<p class="hint">8+ characters, a letter and a number</p>' ?>
      </div>

      <div class="field<?= isset($errors['confirm']) ? ' bad' : '' ?>">
        <label for="confirm">confirm password</label>
        <div class="pw">
          <input id="confirm" name="confirm" type="password" placeholder="type it again" autocomplete="new-password">
          <button type="button" class="show" data-toggle="confirm">show</button>
        </div>
        <?= field_error($errors, 'confirm') ?>
      </div>

      <button class="btn" type="submit">create account</button>
      <p class="swap">have an account? <a href="login.php">log in</a></p>
    </form>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
